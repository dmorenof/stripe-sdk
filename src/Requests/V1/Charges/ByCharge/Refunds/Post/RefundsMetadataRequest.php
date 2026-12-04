<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Charges\ByCharge\Refunds\Post;

final class RefundsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RefundsMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\RefundsMetadataRequestVariant2\MetadataVariant2Enum::class];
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
