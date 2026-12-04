<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Post\PaymentMethodData;

/**
 * param
 */
final class DataUpiRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\PaymentIntents\ByIntent\Post\PaymentMethodData\Upi\MandateOptionsRequest $mandate_options;
}
