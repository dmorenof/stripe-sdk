<?php

declare(strict_types=1);

namespace StripeSDK\Requests\BankAccountRequest18Variant1;

/**
 * invoice_linked_account_options_param
 */
final class FinancialConnectionsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\BankAccountRequest18Variant1\FinancialConnections\ConnectionsFiltersRequest $filters;
    public \StripeSDK\Collections\BankAccountRequest18Variant1\FinancialConnections\ConnectionsPermissionsCollection $permissions;
    public \StripeSDK\Collections\BankAccountRequest18Variant1\FinancialConnections\ConnectionsPrefetchCollection $prefetch;
}
