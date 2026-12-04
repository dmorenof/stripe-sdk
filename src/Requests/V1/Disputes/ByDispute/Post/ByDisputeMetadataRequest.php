<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Disputes\ByDispute\Post;

final class ByDisputeMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByDisputeMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByDisputeMetadataRequestVariant2\MetadataVariant2Enum::class];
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
