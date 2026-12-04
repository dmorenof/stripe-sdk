<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentLinks\Post\SubscriptionData;

/**
 * subscription_data_invoice_settings_params
 */
final class InvoiceSettingsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\PaymentLinks\Post\SubscriptionData\InvoiceSettings\SettingsIssuerRequest $issuer;
}
