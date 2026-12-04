<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Dispute;

final class TransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Transaction::class];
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
                'type',
            ],
            'enum' => [
                'object' => [
                    'issuing.transaction',
                ],
                'type' => [
                    'capture',
                    'refund',
                ],
            ],
        ],
    ];
}
