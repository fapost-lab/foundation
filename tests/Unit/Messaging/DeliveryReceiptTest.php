<?php

declare(strict_types=1);

namespace Fapost\Foundation\Tests\Unit\Messaging;

use Fapost\Foundation\Messaging\DeliveryReceipt;
use Fapost\Foundation\Messaging\DeliveryReceiptStatus;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class DeliveryReceiptTest extends TestCase
{
    public function test_it_carries_the_provider_message_id_and_the_status(): void
    {
        $receipt = new DeliveryReceipt('wamid.123', DeliveryReceiptStatus::Delivered);

        $this->assertSame('wamid.123', $receipt->providerMessageId);
        $this->assertSame(DeliveryReceiptStatus::Delivered, $receipt->status);
    }

    public function test_an_empty_provider_message_id_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DeliveryReceipt('', DeliveryReceiptStatus::Sent);
    }

    public function test_a_whitespace_provider_message_id_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DeliveryReceipt("  \t\n", DeliveryReceiptStatus::Read);
    }

    public function test_the_status_values_are_exactly_the_four_receipt_kinds(): void
    {
        $this->assertSame(
            ['sent', 'delivered', 'read', 'failed'],
            array_map(static fn (DeliveryReceiptStatus $status): string => $status->value, DeliveryReceiptStatus::cases()),
        );
    }
}
