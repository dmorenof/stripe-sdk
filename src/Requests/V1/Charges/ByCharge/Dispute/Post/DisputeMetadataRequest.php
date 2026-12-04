<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Charges\ByCharge\Dispute\Post;

final class DisputeMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DisputeMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\DisputeMetadataRequestVariant2\MetadataVariant2Enum::class];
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
