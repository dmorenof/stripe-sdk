<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout;

/**
 * CheckoutWechatPayPaymentMethodOptions
 */
final class WechatPayPaymentMethodOptions extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'app_id' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The app ID registered with WeChat Pay. Only required when client is iOS or Android.
     */
    public ?string $app_id {
        set {
            $this->assigning('app_id', $value);
            $this->app_id = $value;
        }
    }
    /**
     * The client type that the end customer will pay from
     */
    public ?\StripeSDK\Enums\Checkout\WechatPayPaymentMethodOptions\ClientEnum $client;
    /**
     * Indicates that you intend to make future payments with this PaymentIntent's payment method.
     *
     * If you provide a Customer with the PaymentIntent, you can use this parameter to [attach the payment method](/payments/save-during-payment) to the Customer after the PaymentIntent is confirmed and the customer completes any required actions. If you don't provide a Customer, you can still [attach](/api/payment_methods/attach) the payment method to a Customer after the transaction completes.
     *
     * If the payment method is `card_present` and isn't a digital wallet, Stripe creates and attaches a [generated_card](/api/charges/object#charge_object-payment_method_details-card_present-generated_card) payment method representing the card to the Customer instead.
     *
     * When processing card payments, Stripe uses `setup_future_usage` to help you comply with regional legislation and network rules, such as [SCA](/strong-customer-authentication).
     */
    public \StripeSDK\Enums\Checkout\WechatPayPaymentMethodOptions\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'app_id' => $value === null || is_string($value) ? $this->app_id = $value : parent::assignMember($name, $value),
            'client' => $value === null || is_string($value) ? $this->client = $value === null ? null : \StripeSDK\Enums\Checkout\WechatPayPaymentMethodOptions\ClientEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\Checkout\WechatPayPaymentMethodOptions\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
