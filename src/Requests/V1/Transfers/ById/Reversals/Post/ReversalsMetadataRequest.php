<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Transfers\ById\Reversals\Post;

final class ReversalsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ReversalsMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ReversalsMetadataRequestVariant2\MetadataVariant2Enum::class];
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
