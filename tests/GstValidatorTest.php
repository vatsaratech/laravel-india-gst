<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Tests;

use PHPUnit\Framework\TestCase;
use Vatsara\IndiaGst\Support\GstValidator;
use Vatsara\IndiaGst\Support\IndianStates;

final class GstValidatorTest extends TestCase
{
    public function test_validates_gstin_with_mod36_checksum(): void
    {
        $prefix = '24AAACC1206D1Z';
        $checksum = GstValidator::computeGstinChecksum($prefix);
        $validGstin = $prefix.$checksum;

        $this->assertTrue(GstValidator::isValidGstin($validGstin));
        $this->assertTrue(GstValidator::isValidGstin(strtolower($validGstin)));
        $this->assertSame('24', GstValidator::extractStateCode($validGstin));
        $this->assertSame('Gujarat', GstValidator::extractStateName($validGstin));
        $this->assertSame('AAACC1206D', GstValidator::extractPan($validGstin));

        // Corrupt the checksum character.
        $wrongChar = $checksum === 'A' ? 'B' : 'A';
        $this->assertFalse(GstValidator::isValidGstin($prefix.$wrongChar));
        $this->assertFalse(GstValidator::isValidGstin('99AAACC1206D1Z5'));
        $this->assertFalse(GstValidator::isValidGstin('INVALID'));
    }

    public function test_validates_pan_ifsc_and_hsn(): void
    {
        $this->assertTrue(GstValidator::isValidPan('ABCPD1234F'));
        $this->assertTrue(GstValidator::isValidPan('aaacc1206d'));
        $this->assertFalse(GstValidator::isValidPan('ABCXE1234F')); // Invalid entity type X
        $this->assertFalse(GstValidator::isValidPan('ABC123'));

        $this->assertTrue(GstValidator::isValidIfsc('SBIN0001234'));
        $this->assertFalse(GstValidator::isValidIfsc('SBIN1001234')); // 5th char must be 0

        $this->assertTrue(GstValidator::isValidHsn('9983'));
        $this->assertTrue(GstValidator::isValidHsn('998314'));
        $this->assertTrue(GstValidator::isValidHsn('84713010'));
        $this->assertFalse(GstValidator::isValidHsn('123'));
    }

    public function test_indian_state_lookup(): void
    {
        $this->assertTrue(IndianStates::exists('24'));
        $this->assertSame('Gujarat', IndianStates::name('24'));
        $this->assertSame('Maharashtra', IndianStates::name('27'));
        $this->assertFalse(IndianStates::exists('99'));
        $this->assertNull(IndianStates::name('99'));
    }
}
