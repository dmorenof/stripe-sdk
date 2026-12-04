<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Subscription;

/**
 * SubscriptionSchedulesResourceDefaultSettingsAutomaticTax
 */
final class SchedulesResourceDefaultSettingsAutomaticTax extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    /**
     * If Stripe disabled automatic tax, this enum describes why.
     */
    public ?\StripeSDK\Enums\Subscription\SchedulesResourceDefaultSettingsAutomaticTax\DisabledReasonEnum $disabled_reason;
    /**
     * Whether Stripe automatically computes tax on invoices created during this phase.
     */
    public bool $enabled;
    /**
     * The account that's liable for tax. If set, the business address and tax registrations required to perform the tax calculation are loaded from this account. The tax transaction is returned in the report of the connected account.
     */
    public ?\StripeSDK\DTOs\ConnectAccountReference $liability;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'disabled_reason' => $value === null || is_string($value) ? $this->disabled_reason = $value === null ? null : \StripeSDK\Enums\Subscription\SchedulesResourceDefaultSettingsAutomaticTax\DisabledReasonEnum::from($value) : parent::assignMember($name, $value),
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'liability' => $value === null || $value instanceof \stdClass ? $this->liability = $value === null ? null : new \StripeSDK\DTOs\ConnectAccountReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
