<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\PagesCheckoutSessionShippingCost;

final class ShippingRateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\ShippingRate::class, 'null'];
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
                'livemode',
                'metadata',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'shipping_rate',
                ],
                'type' => [
                    'fixed_amount',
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
