<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Vatsara\IndiaGst\Support\GstValidator;

/**
 * Registers `gstin`, `pan`, and `ifsc` validation rules in Laravel.
 */
final class IndiaGstServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Validator::extend('gstin', fn (string $attr, mixed $val): bool => is_string($val) && GstValidator::isValidGstin($val), 'The :attribute must be a valid 15-character Indian GSTIN.');
        Validator::extend('pan', fn (string $attr, mixed $val): bool => is_string($val) && GstValidator::isValidPan($val), 'The :attribute must be a valid 10-character Indian PAN.');
        Validator::extend('ifsc', fn (string $attr, mixed $val): bool => is_string($val) && GstValidator::isValidIfsc($val), 'The :attribute must be a valid 11-character Indian IFSC code.');
    }
}
