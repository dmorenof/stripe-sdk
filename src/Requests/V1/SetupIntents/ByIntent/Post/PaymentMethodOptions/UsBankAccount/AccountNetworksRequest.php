<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount;

/**
 * networks_options_param
 */
final class AccountNetworksRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\Networks\NetworksRequestedCollection $requested;
}
