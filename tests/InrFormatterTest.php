<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Tests;

use PHPUnit\Framework\TestCase;
use Vatsara\IndiaGst\Support\InrFormatter;

final class InrFormatterTest extends TestCase
{
    public function test_formats_indian_lakhs_and_crores(): void
    {
        $this->assertSame('₹500.00', InrFormatter::format(500));
        $this->assertSame('₹1,25,450.00', InrFormatter::format(125450));
        $this->assertSame('₹1,23,45,678.90', InrFormatter::format(12345678.9));
        $this->assertSame('-₹12,500', InrFormatter::format(-12500, 0));
        $this->assertSame('1,25,450.00', InrFormatter::format(125450, 2, false));
    }

    public function test_converts_amount_to_indian_words(): void
    {
        $this->assertSame(
            'One Lakh Twenty Five Thousand Four Hundred Fifty Rupees Only',
            InrFormatter::toWords(125450),
        );
        $this->assertSame(
            'One Crore Five Thousand Rupees and Fifty Paise Only',
            InrFormatter::toWords(10005000.50),
        );
        $this->assertSame('One Rupee and One Paisa Only', InrFormatter::toWords(1.01));
    }
}
