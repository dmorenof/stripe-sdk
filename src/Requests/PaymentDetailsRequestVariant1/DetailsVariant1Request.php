<?php

declare(strict_types=1);

namespace StripeSDK\Requests\PaymentDetailsRequestVariant1;

/**
 * payment_details
 */
final class DetailsVariant1Request extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\PaymentDetailsRequestVariant1\CustomerReferenceRequest $customer_reference;
    public \StripeSDK\Requests\PaymentDetailsRequestVariant1\OrderReferenceRequest $order_reference;
}
