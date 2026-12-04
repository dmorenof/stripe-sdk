<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Coupons\Post;

final class CouponsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CouponsMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\CouponsMetadataRequestVariant2\MetadataVariant2Enum::class];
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
