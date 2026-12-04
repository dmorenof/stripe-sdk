<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Customer\BalanceTransaction;

final class CreditNoteDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Credit\Note::class, 'null'];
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
                'amount_shipping',
                'created',
                'currency',
                'customer',
                'discount_amount',
                'discount_amounts',
                'id',
                'invoice',
                'lines',
                'livemode',
                'number',
                'object',
                'pdf',
                'post_payment_amount',
                'pre_payment_amount',
                'pretax_credit_amounts',
                'refunds',
                'status',
                'subtotal',
                'total',
                'type',
            ],
            'enum' => [
                'object' => [
                    'credit_note',
                ],
                'status' => [
                    'issued',
                    'void',
                ],
                'type' => [
                    'mixed',
                    'post_payment',
                    'pre_payment',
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
