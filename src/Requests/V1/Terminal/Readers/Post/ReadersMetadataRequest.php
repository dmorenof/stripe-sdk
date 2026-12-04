<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Terminal\Readers\Post;

final class ReadersMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ReadersMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ReadersMetadataRequestVariant2\MetadataVariant2Enum::class];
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
