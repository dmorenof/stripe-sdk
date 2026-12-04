<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

final class AllowedUpdatesRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request2Variant1Collection::class, \StripeSDK\Enums\AllowedUpdatesRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'string',
                ],
                'rules' => [
                    'enum' => [
                        'price',
                        'promotion_code',
                        'quantity',
                    ],
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
