# Laravel India GST (`vatsaratech/laravel-india-gst`)

A lightweight, zero-bloat PHP & Laravel toolkit for Indian billing, POS, and SaaS applications:

- **GSTIN Validator** (15-character format, official state code check, and **Mod-36 checksum verification**)
- **PAN, IFSC & HSN/SAC Validators** + Laravel `ValidationRule` classes and string rules (`gstin`, `pan`, `ifsc`)
- **GST Tax Calculator** (auto-splits `CGST + SGST` for intra-state or `IGST` for inter-state; supports both tax-exclusive and tax-inclusive amounts)
- **INR Formatter & Words** (`₹1,25,450.00` Indian Lakh/Crore grouping & *"One Lakh Twenty-Five Thousand..."* invoice words)

---

## Installation

```bash
composer require vatsaratech/laravel-india-gst
```

Laravel auto-discovers `Vatsara\IndiaGst\IndiaGstServiceProvider`. Works standalone in plain PHP `^8.2` as well.

---

## Quick Usage

### 1. Validate GSTIN, PAN, IFSC & HSN

```php
use Vatsara\IndiaGst\Support\GstValidator;

GstValidator::isValidGstin('24AAACC1206D1Z5'); // validates format, state, PAN & mod-36 checksum
GstValidator::extractStateCode('24AAACC1206D1Z5'); // '24'
GstValidator::extractStateName('24AAACC1206D1Z5'); // 'Gujarat'
GstValidator::extractPan('24AAACC1206D1Z5');       // 'AAACC1206D'

GstValidator::isValidPan('AAACC1206D');    // true
GstValidator::isValidIfsc('SBIN0001234');  // true
GstValidator::isValidHsn('998314');        // true
```

### 2. Laravel Request Validation

```php
use Vatsara\IndiaGst\Rules\ValidGstin;
use Vatsara\IndiaGst\Rules\ValidPan;
use Vatsara\IndiaGst\Rules\ValidIfsc;

$request->validate([
    'gstin' => ['required', new ValidGstin()],
    'pan'   => ['required', new ValidPan()],
    'ifsc'  => ['required', new ValidIfsc()],
]);

// Or using registered string rules:
$request->validate([
    'gstin' => 'required|gstin',
    'pan'   => 'required|pan',
    'ifsc'  => 'required|ifsc',
]);
```

### 3. Calculate GST Breakup (CGST/SGST vs IGST)

```php
use Vatsara\IndiaGst\Support\GstCalculator;

// Intra-state (Gujarat 24 -> Gujarat 24), tax-exclusive:
$intra = GstCalculator::calculate(1000, 18, '24', '24');
// ['tax_type' => 'intra_state', 'cgst_amount' => 90.0, 'sgst_amount' => 90.0, 'igst_amount' => 0.0, 'grand_total' => 1180.0]

// Inter-state using full GSTINs, tax-inclusive:
$inter = GstCalculator::calculate(1180, 18, '24AAACC1206D1Z5', '27AAACC1206D1Z5', taxInclusive: true);
// ['tax_type' => 'inter_state', 'taxable_amount' => 1000.0, 'igst_amount' => 180.0, 'grand_total' => 1180.0]
```

### 4. Format INR & Invoice Words

```php
use Vatsara\IndiaGst\Support\InrFormatter;

InrFormatter::format(125450);      // '₹1,25,450.00'
InrFormatter::format(12345678.9);  // '₹1,23,45,678.90'
InrFormatter::toWords(125450.50);  // 'One Lakh Twenty-Five Thousand Four Hundred Fifty Rupees and Fifty Paise Only'
```

---

## Running Tests

```bash
composer install
vendor/bin/phpunit
```

---

## License

MIT License. Built and maintained by [Vatsara Technologies](https://vatsaratech.com).
