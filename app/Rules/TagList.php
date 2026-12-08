<?php

namespace App\Rules;

use App\Support\Tags;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Lista de etiquetas separadas por coma: máximo de etiquetas y largo máximo de cada una. */
class TagList implements ValidationRule
{
    public function __construct(private int $maxLength = 40, private int $maxTags = 30)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $tags = Tags::split((string) $value);

        if (count($tags) > $this->maxTags) {
            $fail("Puedes usar como máximo {$this->maxTags} etiquetas.");

            return;
        }

        foreach ($tags as $tag) {
            if (mb_strlen($tag) > $this->maxLength) {
                $fail("Cada etiqueta debe tener como máximo {$this->maxLength} caracteres.");

                return;
            }
        }
    }
}
