<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

/**
 * billing_mode
 */
final class BillingModeRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\Requests\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\ModeFlexibleRequest $flexible;
    public \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\ModeTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\ModeTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
