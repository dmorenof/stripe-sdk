<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsKlarnaRequest3Variant1;

final class OptionsKlarnaRequest3Variant1SubscriptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaRequest3Variant1SubscriptionsRequestVariant1Array\SubscriptionsVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaRequest3Variant1SubscriptionsRequestVariant2\SubscriptionsVariant2Enum::class];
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
