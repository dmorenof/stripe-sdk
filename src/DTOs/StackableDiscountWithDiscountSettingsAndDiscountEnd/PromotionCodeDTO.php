<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\StackableDiscountWithDiscountSettingsAndDiscountEnd;

final class PromotionCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Promotion\Code::class, 'null'];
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
                'code',
                'created',
                'id',
                'livemode',
                'object',
                'promotion',
                'restrictions',
                'times_redeemed',
            ],
            'enum' => [
                'object' => [
                    'promotion_code',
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
