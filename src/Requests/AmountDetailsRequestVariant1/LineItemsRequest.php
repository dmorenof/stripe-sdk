<?php

declare(strict_types=1);

namespace StripeSDK\Requests\AmountDetailsRequestVariant1;

final class LineItemsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\LineItemsRequest2Variant1Array\Request2Variant1Collection::class, \StripeSDK\Enums\LineItemsRequest2Variant2\Request2Variant2Enum::class];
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
                    'product_name',
                    'quantity',
                    'unit_cost',
                ],
                'deep' => [
                    'payment_method_options' => [
                        'json' => [
                            'object',
                        ],
                        'deep' => [
                            'paypal' => [
                                'json' => [
                                    'object',
                                ],
                                'enum' => [
                                    'category' => [
                                        'digital_goods',
                                        'donation',
                                        'physical_goods',
                                    ],
                                ],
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
