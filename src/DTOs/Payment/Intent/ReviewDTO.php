<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\Intent;

final class ReviewDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Review::class, 'null'];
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
                'id',
                'livemode',
                'object',
                'open',
                'opened_reason',
                'reason',
            ],
            'enum' => [
                'object' => [
                    'review',
                ],
                'opened_reason' => [
                    'manual',
                    'rule',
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
