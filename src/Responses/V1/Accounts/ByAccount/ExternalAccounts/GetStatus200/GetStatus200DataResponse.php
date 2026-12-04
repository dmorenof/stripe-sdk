<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Accounts\ByAccount\ExternalAccounts\GetStatus200;

final class GetStatus200DataResponse extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccount::class, \StripeSDK\DTOs\Card::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'country',
                'currency',
                'id',
                'last4',
                'object',
                'status',
            ],
            'enum' => [
                'object' => [
                    'bank_account',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'brand',
                'exp_month',
                'exp_year',
                'funding',
                'id',
                'last4',
                'object',
            ],
            'enum' => [
                'object' => [
                    'card',
                ],
            ],
        ],
    ];
}
