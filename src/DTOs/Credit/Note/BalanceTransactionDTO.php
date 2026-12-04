<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Credit\Note;

final class BalanceTransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Customer\BalanceTransaction::class, 'null'];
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
                'created',
                'currency',
                'customer',
                'ending_balance',
                'id',
                'livemode',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'customer_balance_transaction',
                ],
                'type' => [
                    'adjustment',
                    'applied_to_invoice',
                    'checkout_session_subscription_payment',
                    'checkout_session_subscription_payment_canceled',
                    'credit_note',
                    'initial',
                    'invoice_overpaid',
                    'invoice_too_large',
                    'invoice_too_small',
                    'migration',
                    'unapplied_from_invoice',
                    'unspent_receiver_credit',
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
