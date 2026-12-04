<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Prices\ByPrice\Post;

final class ByPriceMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByPriceMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByPriceMetadataRequestVariant2\MetadataVariant2Enum::class];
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
