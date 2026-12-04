<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Topups\Post;

final class TopupsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\TopupsMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\TopupsMetadataRequestVariant2\MetadataVariant2Enum::class];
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
