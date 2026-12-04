<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Transfers\ByTransfer\Post;

final class ByTransferMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByTransferMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByTransferMetadataRequestVariant2\MetadataVariant2Enum::class];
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
