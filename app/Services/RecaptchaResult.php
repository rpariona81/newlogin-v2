<?php

namespace App\Services;

/** Resultado de comprobar un token de reCAPTCHA. */
final class RecaptchaResult
{
    private function __construct(
        public readonly bool $passed,
        public readonly string $reason,
        public readonly ?float $score = null,
    ) {
    }

    public static function ok(string $reason = 'ok', ?float $score = null): self
    {
        return new self(true, $reason, $score);
    }

    public static function rejected(string $reason, ?float $score = null): self
    {
        return new self(false, $reason, $score);
    }
}
