<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Charge\AnyOfFailureBalanceTransaction;

final class BalanceTransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Balance\Transaction::class, 'null'];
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
                'available_on',
                'balance_type',
                'created',
                'currency',
                'fee',
                'fee_details',
                'id',
                'net',
                'object',
                'reporting_category',
                'status',
                'type',
            ],
            'enum' => [
                'balance_type' => [
                    'issuing',
                    'payments',
                    'refund_and_dispute_prefunding',
                    'risk_reserved',
                ],
                'object' => [
                    'balance_transaction',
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
