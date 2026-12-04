<?php

declare(strict_types=1);

namespace StripeSDK\Requests\MethodOptionsRequestVariant1CardRequestVariant1RestrictionsRequestVariant1;

final class BrandsBlockedRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\BlockedVariant1Collection::class, \StripeSDK\Enums\BlockedVariant2Enum::class];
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
                        'american_express',
                        'discover_global_network',
                        'mastercard',
                        'visa',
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
