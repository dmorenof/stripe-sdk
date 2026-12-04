<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\StackableDiscountWithDiscountSettingsAndDiscountEnd;

final class CouponDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Coupon::class, 'null'];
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
                'duration',
                'id',
                'livemode',
                'object',
                'times_redeemed',
                'valid',
            ],
            'enum' => [
                'duration' => [
                    'forever',
                    'once',
                    'repeating',
                ],
                'object' => [
                    'coupon',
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
