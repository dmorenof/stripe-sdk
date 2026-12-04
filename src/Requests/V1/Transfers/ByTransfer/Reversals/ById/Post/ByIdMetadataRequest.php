<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Transfers\ByTransfer\Reversals\ById\Post;

final class ByIdMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByIdMetadataRequest10Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByIdMetadataRequest10Variant2\Request10Variant2Enum::class];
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
