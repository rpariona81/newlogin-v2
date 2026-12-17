<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Verifica tokens de reCAPTCHA v3 con el endpoint SiteVerify de Google.
 *
 * Google llama a SiteVerify "heredado" y recomienda CreateAssessment para integraciones nuevas. Se usa
 * SiteVerify por ser más simple y estar bien documentado; todo está aislado en esta clase, así que cambiar
 * a CreateAssessment más adelante no toca el resto de la aplicación.
 *
 * Política (ver config/services.php):
 *  - Token ausente, inválido, de otra acción, de otro host o con puntaje bajo  -> SE RECHAZA.
 *  - Google no responde (red, 5xx), respuesta inesperada o cuota gratuita agotada -> "no disponible":
 *    se deja pasar o se rechaza según RECAPTCHA_FAIL_OPEN. Siguen vigentes la contraseña y el límite de
 *    intentos, así que por defecto se deja pasar y se registra el error.
 *  - Clave secreta incorrecta -> SE RECHAZA y se registra como error: así una mala configuración se nota en
 *    la primera prueba, en vez de desactivar el captcha en silencio.
 */
class RecaptchaVerifier
{
    public function verify(?string $token, string $action, ?string $ip = null): RecaptchaResult
    {
        if (! config('services.recaptcha.enabled')) {
            return RecaptchaResult::ok('disabled');
        }

        if (blank($token)) {
            return $this->rejected('missing_token', $action);
        }

        try {
            $response = Http::asForm()
                ->timeout((int) config('services.recaptcha.timeout', 5))
                ->post(config('services.recaptcha.verify_url'), array_filter([
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]));
        } catch (ConnectionException $e) {
            return $this->unavailable('connection_error: ' . $e->getMessage());
        }

        if (! $response->successful()) {
            return $this->unavailable('http_' . $response->status());
        }

        $data = $response->json();

        if (! is_array($data)) {
            return $this->unavailable('invalid_response');
        }

        // Pasada la cuota gratuita, Google responde "success" con un puntaje fijo de 0.9: no es una
        // verificación real, así que no se trata como tal.
        if (str_contains(strtolower(json_encode($data) ?: ''), 'over free quota')) {
            return $this->unavailable('over_free_quota');
        }

        $codes = (array) ($data['error-codes'] ?? []);

        if (! ($data['success'] ?? false)) {
            if (array_intersect($codes, ['invalid-input-secret', 'missing-input-secret'])) {
                Log::error('reCAPTCHA: la clave secreta es incorrecta o falta (RECAPTCHA_SECRET_KEY).', ['codes' => $codes]);
            }

            return $this->rejected('google_rejected: ' . implode(',', $codes), $action);
        }

        $score = isset($data['score']) ? (float) $data['score'] : null;

        if (($data['action'] ?? null) !== $action) {
            return $this->rejected('action_mismatch', $action, $score);
        }

        $allowedHosts = (array) config('services.recaptcha.allowed_hostnames', []);

        if ($allowedHosts && ! in_array($data['hostname'] ?? '', $allowedHosts, true)) {
            return $this->rejected('hostname_mismatch', $action, $score);
        }

        if ($score === null || $score < (float) config('services.recaptcha.threshold', 0.5)) {
            return $this->rejected('score_too_low', $action, $score);
        }

        return RecaptchaResult::ok('ok', $score);
    }

    private function rejected(string $reason, string $action, ?float $score = null): RecaptchaResult
    {
        // Sin el token ni la IP completa en el registro: solo lo necesario para ajustar el umbral
        Log::warning('reCAPTCHA rechazado', ['reason' => $reason, 'action' => $action, 'score' => $score]);

        return RecaptchaResult::rejected($reason, $score);
    }

    private function unavailable(string $reason): RecaptchaResult
    {
        Log::error('reCAPTCHA no disponible: ' . $reason);

        return config('services.recaptcha.fail_open', true)
            ? RecaptchaResult::ok('unavailable: ' . $reason)
            : RecaptchaResult::rejected('unavailable: ' . $reason);
    }
}
