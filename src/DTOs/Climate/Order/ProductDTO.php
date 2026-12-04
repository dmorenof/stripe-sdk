<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Climate\Order;

final class ProductDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Climate\Product::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'created',
                'current_prices_per_metric_ton',
                'id',
                'livemode',
                'metric_tons_available',
                'name',
                'object',
                'suppliers',
            ],
            'enum' => [
                'object' => [
                    'climate.product',
                ],
            ],
        ],
    ];
}
