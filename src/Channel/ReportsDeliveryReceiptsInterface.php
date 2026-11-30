<?php

declare(strict_types=1);

namespace Fapost\Foundation\Channel;

use Fapost\Foundation\Messaging\DeliveryReceipt;

/**
 * Optional addition to {@see ChannelInboundAdapterInterface}: an adapter that also implements it reports the
 * provider's delivery receipts (sent, delivered, read, failed) found in a webhook body.
 *
 * Like normalize(), deliveryReceipts() is a pure function over the webhook body and runs in the worker, inside
 * the channel's tenant. Core calls it before normalize() and applies each receipt to the outbound message the
 * channel sent with that provider message id. A body that carries only receipts still makes normalize() throw
 * {@see InboundEventIgnoredException}.
 *
 * Core applies a status only forward (sent < delivered < read; failed only before delivered) and ignores a
 * receipt for a message it does not know, so the adapter reports what the provider says and never filters.
 * An older Core that does not know this interface ignores it.
 *
 * @experimental Since foundation 0.51.
 */
interface ReportsDeliveryReceiptsInterface
{
    /**
     * The delivery receipts the webhook body carries.
     *
     * @param  array<string, mixed>  $payload  the decoded webhook body
     * @return list<DeliveryReceipt> empty when the body carries no receipts
     */
    public function deliveryReceipts(array $payload): array;
}
