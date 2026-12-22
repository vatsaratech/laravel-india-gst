<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Vatsara\IndiaGst\Support\GstValidator;

/**
 * Laravel validation rule for 15-character Indian GSTIN with checksum verification.
 */
final class ValidGstin implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! GstValidator::isValidGstin($value)) {
            $fail('The :attribute must be a valid 15-character Indian GSTIN.');
        }
    }
}
