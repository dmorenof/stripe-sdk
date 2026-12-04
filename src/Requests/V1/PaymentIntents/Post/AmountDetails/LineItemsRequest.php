<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\Post\AmountDetails;

final class LineItemsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsVariant1Collection::class, \StripeSDK\Enums\ItemsVariant2Enum::class];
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
