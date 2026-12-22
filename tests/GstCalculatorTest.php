<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Vatsara\IndiaGst\Support\GstCalculator;

final class GstCalculatorTest extends TestCase
{
    public function test_intra_state_exclusive_splits_cgst_and_sgst(): void
    {
        $res = GstCalculator::calculate(1000.0, 18.0, '24', '24');

        $this->assertSame('intra_state', $res['tax_type']);
        $this->assertSame(1000.0, $res['taxable_amount']);
        $this->assertSame(9.0, $res['cgst_rate']);
        $this->assertSame(9.0, $res['sgst_rate']);
        $this->assertSame(0.0, $res['igst_rate']);
        $this->assertSame(90.0, $res['cgst_amount']);
        $this->assertSame(90.0, $res['sgst_amount']);
        $this->assertSame(0.0, $res['igst_amount']);
        $this->assertSame(180.0, $res['total_tax']);
        $this->assertSame(1180.0, $res['grand_total']);
    }

    public function test_inter_state_inclusive_computes_igst(): void
    {
        $res = GstCalculator::calculate(1180.0, 18.0, '24AAACC1206D1Z5', '27AAACC1206D1Z5', true);

        $this->assertSame('inter_state', $res['tax_type']);
        $this->assertSame('24', $res['seller_state_code']);
        $this->assertSame('27', $res['buyer_state_code']);
        $this->assertSame(1000.0, $res['taxable_amount']);
        $this->assertSame(0.0, $res['cgst_amount']);
        $this->assertSame(0.0, $res['sgst_amount']);
        $this->assertSame(180.0, $res['igst_amount']);
        $this->assertSame(1180.0, $res['grand_total']);
    }

    public function test_rejects_invalid_state_or_negative_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        GstCalculator::calculate(-100.0, 18.0, '24', '24');
    }
}
