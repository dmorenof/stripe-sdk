<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ProductCatalogImplEndpointsTrialOfferResource\Transition;

final class PriceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Price::class, \StripeSDK\DTOs\Deleted\Price::class];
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
                'billing_scheme',
                'created',
                'currency',
                'id',
                'livemode',
                'metadata',
                'object',
                'product',
                'type',
            ],
            'enum' => [
                'billing_scheme' => [
                    'per_unit',
                    'tiered',
                ],
                'object' => [
                    'price',
                ],
                'type' => [
                    'one_time',
                    'recurring',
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
                    'price',
                ],
            ],
        ],
    ];
}
