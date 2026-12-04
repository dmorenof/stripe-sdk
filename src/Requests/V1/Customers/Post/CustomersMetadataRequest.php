<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\Post;

final class CustomersMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CustomersMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\CustomersMetadataRequestVariant2\MetadataVariant2Enum::class];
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
