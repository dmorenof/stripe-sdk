<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PromotionCodes\ByPromotionCode\Post;

final class ByPromotionCodeMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByPromotionCodeMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByPromotionCodeMetadataRequestVariant2\MetadataVariant2Enum::class];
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
