<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Vatsara\IndiaGst\Support\GstValidator;

/**
 * Laravel validation rule for 11-character Indian bank IFSC code.
 */
final class ValidIfsc implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! GstValidator::isValidIfsc($value)) {
            $fail('The :attribute must be a valid 11-character Indian IFSC code.');
        }
    }
}
