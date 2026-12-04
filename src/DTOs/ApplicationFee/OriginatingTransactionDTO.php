<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ApplicationFee;

final class OriginatingTransactionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Charge::class, 'null'];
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
                'amount_captured',
                'amount_refunded',
                'billing_details',
                'captured',
                'created',
                'currency',
                'disputed',
                'id',
                'livemode',
                'metadata',
                'object',
                'paid',
                'refunded',
                'status',
            ],
            'enum' => [
                'object' => [
                    'charge',
                ],
                'status' => [
                    'failed',
                    'pending',
                    'succeeded',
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
