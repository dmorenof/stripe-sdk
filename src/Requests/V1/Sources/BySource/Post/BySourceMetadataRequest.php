<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Sources\BySource\Post;

final class BySourceMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\BySourceMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\BySourceMetadataRequestVariant2\MetadataVariant2Enum::class];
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
