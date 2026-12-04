<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\ByCustomer\Post;

/**
 * cash_balance_param
 *
 * Balance information and default balance settings for this customer.
 */
final class CashBalanceRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Customers\ByCustomer\Post\CashBalance\BalanceSettingsRequest $settings;
}
