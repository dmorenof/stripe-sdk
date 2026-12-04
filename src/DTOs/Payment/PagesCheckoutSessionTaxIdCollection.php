<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

/**
 * PaymentPagesCheckoutSessionTaxIDCollection
 */
final class PagesCheckoutSessionTaxIdCollection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
        'required',
    ];

    /**
     * Indicates whether tax ID collection is enabled for the session
     */
    public bool $enabled;
    /**
     * Indicates whether a tax ID is required on the payment page
     */
    public \StripeSDK\Enums\Payment\PagesCheckoutSessionTaxIdCollection\RequiredEnum $required;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'required' => is_string($value) ? $this->required = \StripeSDK\Enums\Payment\PagesCheckoutSessionTaxIdCollection\RequiredEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
