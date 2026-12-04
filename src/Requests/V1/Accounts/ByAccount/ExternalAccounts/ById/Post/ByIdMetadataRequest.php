<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\ExternalAccounts\ById\Post;

final class ByIdMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByIdMetadataRequest2Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByIdMetadataRequest2Variant2\Request2Variant2Enum::class];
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
