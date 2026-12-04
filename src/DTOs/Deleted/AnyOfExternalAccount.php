<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Deleted;

final class AnyOfExternalAccount extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Deleted\BankAccount::class, \StripeSDK\DTOs\Deleted\Card::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'id',
                'object',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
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
                'deleted',
                'id',
                'object',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'object' => [
                    'card',
                ],
            ],
        ],
    ];
}
