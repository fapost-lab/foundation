<?php

declare(strict_types=1);

namespace Fapost\Foundation\Messaging;

use InvalidArgumentException;

/**
 * A provider's report on one outbound message: its new delivery status.
 *
 * The id is the provider's id of an outbound message, the same id the connector's sender returned in
 * {@see DeliveryResult::$providerMessageId}. It must be unique within the channel: a provider that numbers messages per
 * chat composes the chat and the message (`<chat>:<message>`) in its sender and in its receipts alike, or one receipt
 * would update every message of the channel with that number.
 *
 * @experimental Since foundation 0.51.
 */
final readonly class DeliveryReceipt
{
    /**
     * @throws InvalidArgumentException when the provider message id is empty or only whitespace
     */
    public function __construct(
        public string $providerMessageId,
        public DeliveryReceiptStatus $status,
    ) {
        if ('' === mb_trim($providerMessageId)) {
            throw new InvalidArgumentException('A delivery receipt needs the provider message id of the message it reports on.');
        }
    }
}
