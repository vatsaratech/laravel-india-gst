<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Support;

/**
 * Validators and extractors for Indian GSTIN, PAN, IFSC, and HSN/SAC identifiers.
 */
final class GstValidator
{
    private const CHECKSUM_CHARS = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    private const PAN_ENTITY_TYPES = ['P', 'C', 'H', 'A', 'B', 'G', 'J', 'L', 'F', 'T'];

    public static function isValidGstin(string $gstin): bool
    {
        $gstin = strtoupper(trim($gstin));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $gstin)) {
            return false;
        }

        if (! IndianStates::exists(substr($gstin, 0, 2))) {
            return false;
        }

        if (! self::isValidPan(substr($gstin, 2, 10))) {
            return false;
        }

        return $gstin[14] === self::computeGstinChecksum(substr($gstin, 0, 14));
    }

    public static function computeGstinChecksum(string $prefix14): string
    {
        $prefix14 = strtoupper(trim($prefix14));
        $factor = 1;
        $sum = 0;
        $modulus = strlen(self::CHECKSUM_CHARS);

        for ($i = 0; $i < 14; $i++) {
            $codePoint = strpos(self::CHECKSUM_CHARS, $prefix14[$i]);
            if ($codePoint === false) {
                return '';
            }

            $digit = $codePoint * $factor;
            $factor = $factor === 2 ? 1 : 2;
            $sum += intdiv($digit, $modulus) + ($digit % $modulus);
        }

        $checkCodePoint = ($modulus - ($sum % $modulus)) % $modulus;

        return self::CHECKSUM_CHARS[$checkCodePoint];
    }

    public static function extractStateCode(string $gstin): ?string
    {
        $gstin = strtoupper(trim($gstin));
        if (strlen($gstin) < 2) {
            return null;
        }

        $code = substr($gstin, 0, 2);

        return IndianStates::exists($code) ? $code : null;
    }

    public static function extractStateName(string $gstin): ?string
    {
        $code = self::extractStateCode($gstin);

        return $code !== null ? IndianStates::name($code) : null;
    }

    public static function extractPan(string $gstin): ?string
    {
        $gstin = strtoupper(trim($gstin));
        if (strlen($gstin) < 12) {
            return null;
        }

        $pan = substr($gstin, 2, 10);

        return self::isValidPan($pan) ? $pan : null;
    }

    public static function isValidPan(string $pan): bool
    {
        $pan = strtoupper(trim($pan));

        if (! preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) {
            return false;
        }

        return in_array($pan[3], self::PAN_ENTITY_TYPES, true);
    }

    public static function isValidIfsc(string $ifsc): bool
    {
        $ifsc = strtoupper(trim($ifsc));

        return (bool) preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc);
    }

    public static function isValidHsn(string $hsn): bool
    {
        $hsn = trim($hsn);

        return (bool) preg_match('/^(?:[0-9]{4}|[0-9]{6}|[0-9]{8})$/', $hsn);
    }
}
