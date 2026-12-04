<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\InvoicesResource\PretaxCreditAmount;

final class BalanceTransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Billing\CreditBalanceTransaction::class, 'null'];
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
                'credit_grant',
                'effective_at',
                'id',
                'livemode',
                'object',
            ],
            'enum' => [
                'object' => [
                    'billing.credit_balance_transaction',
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
