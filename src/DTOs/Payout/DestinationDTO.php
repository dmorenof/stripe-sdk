<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payout;

final class DestinationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\BankAccount::class, \StripeSDK\DTOs\Card::class, \StripeSDK\DTOs\Deleted\BankAccount::class, \StripeSDK\DTOs\Deleted\Card::class, 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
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
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
