<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Authorizations\ByAuthorization\Decline\Post;

final class DeclineMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DeclineMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\DeclineMetadataRequestVariant2\MetadataVariant2Enum::class];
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
