<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * setup_intent_payment_method_options_param
 */
final class OptionsPixRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\MandateOptionsRequest $mandate_options;
}
