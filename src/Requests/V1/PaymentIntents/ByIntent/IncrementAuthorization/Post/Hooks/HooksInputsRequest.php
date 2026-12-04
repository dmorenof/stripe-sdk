<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks;

/**
 * async_workflows_inputs_param
 */
final class HooksInputsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks\Inputs\InputsTaxRequest $tax;
}
