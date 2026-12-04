<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\BankAccounts\ById\Post;

final class ByIdMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByIdMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByIdMetadataRequestVariant2\MetadataVariant2Enum::class];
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
