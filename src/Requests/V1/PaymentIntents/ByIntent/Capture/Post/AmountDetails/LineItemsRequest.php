<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails;

final class LineItemsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\LineItemsRequest3Variant1Array\Request3Variant1Collection::class, \StripeSDK\Enums\LineItemsRequest3Variant2\Request3Variant2Enum::class];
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
