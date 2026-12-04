<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Plan;

final class ProductDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Product::class, \StripeSDK\DTOs\Deleted\Product::class, 'null'];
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
                'active',
                'created',
                'id',
                'images',
                'livemode',
                'marketing_features',
                'metadata',
                'name',
                'object',
                'updated',
            ],
            'enum' => [
                'object' => [
                    'product',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'id',
                'object',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'object' => [
                    'product',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
