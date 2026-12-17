<?php

namespace Tests\Feature;

use App\Services\RecaptchaVerifier;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Ejecutar con: php artisan test --filter=RecaptchaVerifierTest (no llama a Google: usa Http::fake). */
class RecaptchaVerifierTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.recaptcha' => [
            'enabled' => true,
            'site_key' => 'site',
            'secret_key' => 'secret',
            'threshold' => 0.5,
            'fail_open' => true,
            'timeout' => 5,
            'verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
            'allowed_hostnames' => [],
        ]]);
    }

    private function verify(?string $token = 'token', string $action = 'manager_login')
    {
        return app(RecaptchaVerifier::class)->verify($token, $action, '127.0.0.1');
    }

    private function fakeGoogle(array $body, int $status = 200): void
    {
        Http::fake(['*' => Http::response($body, $status)]);
    }

    private function goodBody(array $override = []): array
    {
        return array_merge(['success' => true, 'score' => 0.9, 'action' => 'manager_login', 'hostname' => 'manager.test'], $override);
    }

    public function test_passes_with_good_score_and_matching_action(): void
    {
        $this->fakeGoogle($this->goodBody());

        $result = $this->verify();

        $this->assertTrue($result->passed);
        $this->assertSame(0.9, $result->score);
    }

    public function test_rejects_low_score(): void
    {
        $this->fakeGoogle($this->goodBody(['score' => 0.2]));

        $result = $this->verify();

        $this->assertFalse($result->passed);
        $this->assertSame('score_too_low', $result->reason);
    }

    public function test_rejects_token_issued_for_another_action(): void
    {
        $this->fakeGoogle($this->goodBody(['action' => 'otra_accion']));

        $this->assertSame('action_mismatch', $this->verify()->reason);
    }

    public function test_rejects_missing_token_without_calling_google(): void
    {
        Http::fake();

        $this->assertFalse($this->verify(null)->passed);
        $this->assertFalse($this->verify('')->passed);

        Http::assertNothingSent();
    }

    public function test_rejects_when_google_says_failure_even_if_fail_open(): void
    {
        // Una clave secreta equivocada NO debe desactivar el captcha en silencio
        $this->fakeGoogle(['success' => false, 'error-codes' => ['invalid-input-secret']]);

        $this->assertFalse($this->verify()->passed);
    }

    public function test_rejects_duplicate_or_expired_token(): void
    {
        $this->fakeGoogle(['success' => false, 'error-codes' => ['timeout-or-duplicate']]);

        $this->assertFalse($this->verify()->passed);
    }

    public function test_over_free_quota_follows_the_fail_open_setting(): void
    {
        $this->fakeGoogle($this->goodBody(['error-codes' => ['Over free quota.']]));

        $open = $this->verify();
        $this->assertTrue($open->passed);
        $this->assertStringStartsWith('unavailable', $open->reason);

        config(['services.recaptcha.fail_open' => false]);
        $this->assertFalse($this->verify()->passed);
    }

    public function test_server_error_follows_the_fail_open_setting(): void
    {
        $this->fakeGoogle([], 500);
        $this->assertTrue($this->verify()->passed);

        config(['services.recaptcha.fail_open' => false]);
        $this->assertFalse($this->verify()->passed);
    }

    public function test_connection_error_follows_the_fail_open_setting(): void
    {
        Http::fake(function () {
            throw new ConnectionException('timeout');
        });
        $this->assertTrue($this->verify()->passed);

        config(['services.recaptcha.fail_open' => false]);
        $this->assertFalse($this->verify()->passed);
    }

    public function test_disabled_skips_google_entirely(): void
    {
        config(['services.recaptcha.enabled' => false]);
        Http::fake();

        $this->assertTrue($this->verify(null)->passed);

        Http::assertNothingSent();
    }

    public function test_hostname_allow_list_is_enforced_when_configured(): void
    {
        config(['services.recaptcha.allowed_hostnames' => ['manager.tudominio.pe']]);
        $this->fakeGoogle($this->goodBody(['hostname' => 'otro-sitio.com']));

        $this->assertSame('hostname_mismatch', $this->verify()->reason);

        $this->fakeGoogle($this->goodBody(['hostname' => 'manager.tudominio.pe']));
        $this->assertTrue($this->verify()->passed);
    }
}
