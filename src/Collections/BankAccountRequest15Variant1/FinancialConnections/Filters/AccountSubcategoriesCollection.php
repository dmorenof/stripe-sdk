<?php

declare(strict_types=1);

namespace StripeSDK\Collections\BankAccountRequest15Variant1\FinancialConnections\Filters;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\Enums\BankAccountRequest15Variant1\FinancialConnections\Filters\AccountSubcategoriesEnum> */
final class AccountSubcategoriesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\BankAccountRequest15Variant1\FinancialConnections\Filters\AccountSubcategoriesEnum::class;
    protected const array ITEM_VALIDATION = [
        'maxLength' => 5000,
    ];
}
