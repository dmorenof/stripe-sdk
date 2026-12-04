<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Charge;

final class SourceTransferDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Transfer::class, 'null'];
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
                'amount_reversed',
                'created',
                'currency',
                'id',
                'livemode',
                'metadata',
                'object',
                'reversals',
                'reversed',
            ],
            'enum' => [
                'object' => [
                    'transfer',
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
