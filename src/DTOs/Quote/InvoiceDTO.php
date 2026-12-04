<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Quote;

final class InvoiceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Invoice::class, \StripeSDK\DTOs\Deleted\Invoice::class, 'null'];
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
                'amount_due',
                'amount_overpaid',
                'amount_paid',
                'amount_paid_off_stripe',
                'amount_remaining',
                'amount_shipping',
                'attempt_count',
                'attempted',
                'auto_advance',
                'automatic_tax',
                'collection_method',
                'created',
                'currency',
                'customer',
                'default_tax_rates',
                'discounts',
                'id',
                'issuer',
                'lines',
                'livemode',
                'object',
                'payment_settings',
                'period_end',
                'period_start',
                'post_payment_credit_notes_amount',
                'pre_payment_credit_notes_amount',
                'starting_balance',
                'status_transitions',
                'subtotal',
                'total',
            ],
            'enum' => [
                'collection_method' => [
                    'charge_automatically',
                    'send_invoice',
                ],
                'object' => [
                    'invoice',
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
                    'invoice',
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
