<?php

declare(strict_types=1);

namespace StripeSDK\Collections\BankAccountRequest11Variant1\FinancialConnections;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\Enums\BankAccountRequest11Variant1\FinancialConnections\ConnectionsPermissionsEnum> */
final class ConnectionsPermissionsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\BankAccountRequest11Variant1\FinancialConnections\ConnectionsPermissionsEnum::class;
    protected const array ITEM_VALIDATION = [
        'maxLength' => 5000,
    ];
}
