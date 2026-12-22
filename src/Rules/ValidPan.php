<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Vatsara\IndiaGst\Support\GstValidator;

/**
 * Laravel validation rule for 10-character Indian PAN.
 */
final class ValidPan implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! GstValidator::isValidPan($value)) {
            $fail('The :attribute must be a valid 10-character Indian PAN.');
        }
    }
}
