<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Transfer\Reversal;

final class PaymentRefundDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Refund::class, 'null'];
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
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'refund',
                ],
                'pending_reason' => [
                    'charge_pending',
                    'insufficient_funds',
                    'processing',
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
