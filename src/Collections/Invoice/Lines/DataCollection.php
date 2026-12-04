<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice\Lines;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\DTOs\LineItem> */
final class DataCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\LineItem::class;
}
