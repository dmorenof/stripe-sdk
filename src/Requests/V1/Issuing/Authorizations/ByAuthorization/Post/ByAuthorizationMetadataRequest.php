<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Authorizations\ByAuthorization\Post;

final class ByAuthorizationMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByAuthorizationMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByAuthorizationMetadataRequestVariant2\MetadataVariant2Enum::class];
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
