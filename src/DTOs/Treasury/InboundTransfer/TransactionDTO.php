<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury\InboundTransfer;

final class TransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Treasury\Transaction::class, 'null'];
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
                'balance_impact',
                'created',
                'currency',
                'description',
                'financial_account',
                'flow_type',
                'id',
                'livemode',
                'object',
                'status',
                'status_transitions',
            ],
            'enum' => [
                'flow_type' => [
                    'credit_reversal',
                    'debit_reversal',
                    'inbound_transfer',
                    'issuing_authorization',
                    'other',
                    'outbound_payment',
                    'outbound_transfer',
                    'received_credit',
                    'received_debit',
                ],
                'object' => [
                    'treasury.transaction',
                ],
                'status' => [
                    'open',
                    'posted',
                    'void',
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
