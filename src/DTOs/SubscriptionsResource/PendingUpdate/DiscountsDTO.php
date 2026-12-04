<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\SubscriptionsResource\PendingUpdate;

final class DiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Discount::class];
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
                'id',
                'object',
                'source',
                'start',
            ],
            'enum' => [
                'object' => [
                    'discount',
                ],
            ],
        ],
    ];
}
