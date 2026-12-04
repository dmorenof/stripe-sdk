<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentMethods\ByPaymentMethod\Post;

/**
 * billing_details_inner_params
 *
 * Billing information associated with the PaymentMethod that may be used or required by particular types of payment methods.
 */
final class BillingDetailsRequest extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'tax_id' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Requests\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsAddressRequest $address;
    public \StripeSDK\Requests\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsEmailRequest $email;
    public \StripeSDK\Requests\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsNameRequest $name;
    public \StripeSDK\Requests\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsPhoneRequest $phone;
    public string $tax_id {
        set {
            $this->assigning('tax_id', $value);
            $this->tax_id = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tax_id' => is_string($value) ? $this->tax_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
