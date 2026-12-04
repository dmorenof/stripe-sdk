<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Customer\BalanceResourceCashBalanceTransactionResourceAdjustedForOverdraft;

final class LinkedTransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Customer\CashBalanceTransaction::class];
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
                'created',
                'currency',
                'customer',
                'ending_balance',
                'id',
                'livemode',
                'net_amount',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'customer_cash_balance_transaction',
                ],
                'type' => [
                    'adjusted_for_overdraft',
                    'applied_to_payment',
                    'funded',
                    'funding_reversed',
                    'refunded_from_payment',
                    'return_canceled',
                    'return_initiated',
                    'transferred_to_balance',
                    'unapplied_from_payment',
                ],
            ],
        ],
    ];
}
