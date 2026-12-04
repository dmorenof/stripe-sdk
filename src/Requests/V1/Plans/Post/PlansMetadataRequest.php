<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Plans\Post;

final class PlansMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\PlansMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\PlansMetadataRequestVariant2\MetadataVariant2Enum::class];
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
