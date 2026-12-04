<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Files\Post\FileLinkData;

final class DataMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DataMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\DataMetadataRequestVariant2\MetadataVariant2Enum::class];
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
