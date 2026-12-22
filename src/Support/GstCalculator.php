<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Support;

use InvalidArgumentException;

/**
 * Calculates Indian GST breakups (CGST + SGST for intra-state, IGST for inter-state).
 */
final class GstCalculator
{
    /**
     * Calculate GST breakup from state codes or full 15-character GSTINs.
     *
     * @return array{
     *   tax_type: 'intra_state'|'inter_state',
     *   seller_state_code: string,
     *   buyer_state_code: string,
     *   rate: float,
     *   taxable_amount: float,
     *   cgst_rate: float,
     *   sgst_rate: float,
     *   igst_rate: float,
     *   cgst_amount: float,
     *   sgst_amount: float,
     *   igst_amount: float,
     *   total_tax: float,
     *   grand_total: float
     * }
     */
    public static function calculate(
        float $amount,
        float $ratePercent,
        string $sellerStateOrGstin,
        string $buyerStateOrGstin,
        bool $taxInclusive = false,
    ): array {
        if ($amount < 0) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }

        if ($ratePercent < 0 || $ratePercent > 100) {
            throw new InvalidArgumentException('GST rate must be between 0 and 100.');
        }

        $sellerState = self::resolveStateCode($sellerStateOrGstin);
        $buyerState = self::resolveStateCode($buyerStateOrGstin);

        if ($taxInclusive) {
            $taxable = $ratePercent > 0 ? round($amount / (1 + ($ratePercent / 100)), 2) : round($amount, 2);
            $totalTax = round($amount - $taxable, 2);
            $grandTotal = round($amount, 2);
        } else {
            $taxable = round($amount, 2);
            $totalTax = round($taxable * ($ratePercent / 100), 2);
            $grandTotal = round($taxable + $totalTax, 2);
        }

        $isIntraState = $sellerState === $buyerState;

        if ($isIntraState) {
            $halfRate = round($ratePercent / 2, 2);
            $cgst = round($totalTax / 2, 2);
            // Assign any 1-paisa rounding remainder to SGST so cgst + sgst === totalTax.
            $sgst = round($totalTax - $cgst, 2);
            $igst = 0.0;
            $igstRate = 0.0;
        } else {
            $halfRate = 0.0;
            $cgst = 0.0;
            $sgst = 0.0;
            $igst = $totalTax;
            $igstRate = round($ratePercent, 2);
        }

        return [
            'tax_type' => $isIntraState ? 'intra_state' : 'inter_state',
            'seller_state_code' => $sellerState,
            'buyer_state_code' => $buyerState,
            'rate' => round($ratePercent, 2),
            'taxable_amount' => $taxable,
            'cgst_rate' => $halfRate,
            'sgst_rate' => $halfRate,
            'igst_rate' => $igstRate,
            'cgst_amount' => $cgst,
            'sgst_amount' => $sgst,
            'igst_amount' => $igst,
            'total_tax' => $totalTax,
            'grand_total' => $grandTotal,
        ];
    }

    private static function resolveStateCode(string $value): string
    {
        $trimmed = strtoupper(trim($value));
        $candidate = strlen($trimmed) >= 2 ? substr($trimmed, 0, 2) : str_pad($trimmed, 2, '0', STR_PAD_LEFT);

        if (! IndianStates::exists($candidate)) {
            throw new InvalidArgumentException("Invalid Indian GST state code or GSTIN: {$value}");
        }

        return $candidate;
    }
}
