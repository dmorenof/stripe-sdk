<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsKlarnaRequest2Variant1;

final class OptionsKlarnaRequest2Variant1SubscriptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaRequest2Variant1SubscriptionsRequestVariant1Array\SubscriptionsVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaRequest2Variant1SubscriptionsRequestVariant2\SubscriptionsVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'interval',
                    'reference',
                ],
                'enum' => [
                    'interval' => [
                        'day',
                        'month',
                        'week',
                        'year',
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
