<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\FileLinks\ByLink\Post;

final class ByLinkMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByLinkMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByLinkMetadataRequestVariant2\MetadataVariant2Enum::class];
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
