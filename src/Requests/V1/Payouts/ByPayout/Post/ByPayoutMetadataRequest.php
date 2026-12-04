<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Payouts\ByPayout\Post;

final class ByPayoutMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByPayoutMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByPayoutMetadataRequestVariant2\MetadataVariant2Enum::class];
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
