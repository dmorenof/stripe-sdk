<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Quotes\Post\SubscriptionData;

final class EffectiveDateRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\DateVariant1Enum::class, 'int', \StripeSDK\Enums\DateVariant3Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'current_period_end',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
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
