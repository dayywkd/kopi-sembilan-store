<?php

namespace Tests\Unit;

use App\Services\QrisDinamisService;
use Tests\TestCase;

class QrisDinamisServiceTest extends TestCase
{
    /**
     * Skenario positif: Konversi payload QRIS statis bawaan menjadi QRIS dinamis bernominal + CRC16 valid.
     */
    public function test_generate_dynamic_payload_converts_static_qris_and_inserts_amount_tag_54_with_valid_crc(): void
    {
        // Arrange
        $staticQris = null;
        $amount = 145000;

        // Act
        $payload = QrisDinamisService::generateDynamicPayload($staticQris, $amount);

        // Assert
        $this->assertStringContainsString('010212', $payload);
        $this->assertStringNotContainsString('010211', $payload);
        $this->assertStringContainsString('53033605406145000', $payload);

        $bodyWithoutCrc = substr($payload, 0, -4);
        $expectedCrc = strtoupper(sprintf('%04X', QrisDinamisService::calculateCrc16($bodyWithoutCrc)));
        $this->assertStringEndsWith('6304' . $expectedCrc, $payload);
    }

    /**
     * Skenario positif + sanitasi: Mengganti Tag 54 lama, memotong CRC lama, dan membulatkan nominal desimal ke integer.
     */
    public function test_generate_dynamic_payload_replaces_existing_tag_54_and_truncates_old_crc(): void
    {
        // Arrange
        $customQris = '00020101021153033605405100005802ID6304FFFF';
        $amount = 75000.9;

        // Act
        $payload = QrisDinamisService::generateDynamicPayload($customQris, $amount);

        // Assert
        $this->assertStringNotContainsString('540510000', $payload);
        $this->assertStringContainsString('5303360540575000', $payload);

        $bodyWithoutCrc = substr($payload, 0, -4);
        $expectedCrc = strtoupper(sprintf('%04X', QrisDinamisService::calculateCrc16($bodyWithoutCrc)));
        $this->assertStringEndsWith('6304' . $expectedCrc, $payload);
    }

    /**
     * Skenario cabang fallback: Penyisipan Tag 54 sebelum Tag 5802ID atau di akhir payload ketika Tag 5303360 tidak tersedia.
     */
    public function test_generate_dynamic_payload_fallback_branches_for_tag_58_and_append_end(): void
    {
        // Arrange
        $payloadWithTag58Only = '0002010102115802ID63041234';
        $payloadMinimal = '000201010211';
        $amount = 50000;

        // Act
        $resultTag58 = QrisDinamisService::generateDynamicPayload($payloadWithTag58Only, $amount);
        $resultAppend = QrisDinamisService::generateDynamicPayload($payloadMinimal, $amount);

        // Assert
        $this->assertStringContainsString('5405500005802ID', $resultTag58);
        $this->assertStringContainsString('5405500006304', $resultAppend);

        $expectedCrc58 = strtoupper(sprintf('%04X', QrisDinamisService::calculateCrc16(substr($resultTag58, 0, -4))));
        $expectedCrcAppend = strtoupper(sprintf('%04X', QrisDinamisService::calculateCrc16(substr($resultAppend, 0, -4))));
        $this->assertStringEndsWith($expectedCrc58, $resultTag58);
        $this->assertStringEndsWith($expectedCrcAppend, $resultAppend);
    }

    /**
     * Skenario verifikasi algoritma: Checksum CRC16-CCITT harus cocok dengan vektor standar 0x29B1 dan QRIS statis default.
     */
    public function test_calculate_crc16_matches_known_standard_vector_and_default_static_qris(): void
    {
        // Arrange
        $standardVector = '123456789';
        $defaultWithoutCrc = substr(QrisDinamisService::DEFAULT_STATIC_QRIS, 0, -4);

        // Act
        $vectorCrc = QrisDinamisService::calculateCrc16($standardVector);
        $defaultCrcHex = strtoupper(sprintf('%04X', QrisDinamisService::calculateCrc16($defaultWithoutCrc)));

        // Assert
        $this->assertSame(0x29B1, $vectorCrc);
        $this->assertSame('01A3', $defaultCrcHex);
    }
}
