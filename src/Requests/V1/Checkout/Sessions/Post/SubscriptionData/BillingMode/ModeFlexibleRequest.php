<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode;

/**
 * flexible_params
 */
final class ModeFlexibleRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode\Flexible\ProrationDiscountsEnum $proration_discounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'proration_discounts' => is_string($value) ? $this->proration_discounts = \StripeSDK\Enums\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode\Flexible\ProrationDiscountsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
