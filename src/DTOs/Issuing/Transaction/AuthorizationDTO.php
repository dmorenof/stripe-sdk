<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Transaction;

final class AuthorizationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Authorization::class, 'null'];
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
                'amount',
                'approved',
                'authorization_method',
                'balance_transactions',
                'card',
                'created',
                'currency',
                'id',
                'livemode',
                'merchant_amount',
                'merchant_currency',
                'merchant_data',
                'metadata',
                'object',
                'request_history',
                'status',
                'transactions',
                'verification_data',
            ],
            'enum' => [
                'authorization_method' => [
                    'chip',
                    'contactless',
                    'keyed_in',
                    'online',
                    'swipe',
                ],
                'object' => [
                    'issuing.authorization',
                ],
                'status' => [
                    'closed',
                    'expired',
                    'pending',
                    'reversed',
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
