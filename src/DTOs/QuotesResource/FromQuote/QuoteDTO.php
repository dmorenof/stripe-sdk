<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\QuotesResource\FromQuote;

final class QuoteDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Quote::class];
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
                'amount_subtotal',
                'amount_total',
                'automatic_tax',
                'collection_method',
                'computed',
                'created',
                'discounts',
                'expires_at',
                'id',
                'invoice_settings',
                'livemode',
                'metadata',
                'object',
                'status',
                'status_transitions',
                'subscription_data',
                'total_details',
            ],
            'enum' => [
                'collection_method' => [
                    'charge_automatically',
                    'send_invoice',
                ],
                'object' => [
                    'quote',
                ],
                'status' => [
                    'accepted',
                    'canceled',
                    'draft',
                    'open',
                ],
            ],
        ],
    ];
}
