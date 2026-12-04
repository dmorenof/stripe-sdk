<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna;

final class KlarnaSubscriptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\KlarnaSubscriptionsRequest4Variant1Array\Request4Variant1Collection::class, \StripeSDK\Enums\KlarnaSubscriptionsRequest4Variant2\Request4Variant2Enum::class];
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
                    'next_billing',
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
