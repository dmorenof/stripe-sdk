<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

/**
 * linked_account_options_filters_param
 */
final class ConnectionsFiltersRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters\AccountSubcategoriesCollection $account_subcategories;
}
