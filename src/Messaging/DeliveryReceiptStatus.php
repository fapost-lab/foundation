<?php

declare(strict_types=1);

namespace Fapost\Foundation\Messaging;

/**
 * What a provider reports about an outbound message after it was handed over.
 *
 * Since foundation 0.51, experimental.
 */
enum DeliveryReceiptStatus: string
{
    /**
     * The provider accepted the message and sent it on.
     */
    case Sent = 'sent';

    /**
     * The message reached the contact's device.
     */
    case Delivered = 'delivered';

    /**
     * The contact read the message.
     */
    case Read = 'read';

    /**
     * The provider gave up delivering the message.
     */
    case Failed = 'failed';
}
