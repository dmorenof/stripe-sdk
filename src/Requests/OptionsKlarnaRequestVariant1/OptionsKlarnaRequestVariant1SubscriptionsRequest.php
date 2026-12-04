<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsKlarnaRequestVariant1;

final class OptionsKlarnaRequestVariant1SubscriptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaRequestVariant1SubscriptionsRequestVariant1Array\SubscriptionsVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaRequestVariant1SubscriptionsRequestVariant2\SubscriptionsVariant2Enum::class];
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
