<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Checkout\Sessions\BySession\Post;

final class ShippingOptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ShippingOptionsRequestVariant1Array\OptionsVariant1Collection::class, \StripeSDK\Enums\ShippingOptionsRequestVariant2\OptionsVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'deep' => [
                    'shipping_rate_data' => [
                        'json' => [
                            'object',
                        ],
                        'required' => [
                            'display_name',
                        ],
                        'enum' => [
                            'tax_behavior' => [
                                'exclusive',
                                'inclusive',
                                'unspecified',
                            ],
                            'type' => [
                                'fixed_amount',
                            ],
                        ],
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
