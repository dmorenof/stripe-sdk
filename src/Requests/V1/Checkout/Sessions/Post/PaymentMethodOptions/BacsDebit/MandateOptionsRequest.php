<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Checkout\Sessions\Post\PaymentMethodOptions\BacsDebit;

/**
 * payment_method_options_mandate_options_param
 */
final class MandateOptionsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Checkout\Sessions\Post\PaymentMethodOptions\BacsDebit\MandateOptions\ReferencePrefixRequest $reference_prefix;
}
