<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Topups\ByTopup\Post;

final class ByTopupMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByTopupMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByTopupMetadataRequestVariant2\MetadataVariant2Enum::class];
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
