<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Source\Order;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\DTOs\Source\OrderItem> */
final class ItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Source\OrderItem::class;
}
