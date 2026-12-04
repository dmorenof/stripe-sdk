<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Coupons\ByCoupon\Post;

final class ByCouponMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByCouponMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByCouponMetadataRequestVariant2\MetadataVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
