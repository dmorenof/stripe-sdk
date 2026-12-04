<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\FinancialConnections\Sessions\Post;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\Enums\V1\FinancialConnections\Sessions\Post\SessionsPermissionsEnum> */
final class SessionsPermissionsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\V1\FinancialConnections\Sessions\Post\SessionsPermissionsEnum::class;
    protected const array ITEM_VALIDATION = [
        'maxLength' => 5000,
    ];
}
