<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\Post;

final class InvoicesMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\InvoicesMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\InvoicesMetadataRequestVariant2\MetadataVariant2Enum::class];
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
