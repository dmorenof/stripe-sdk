<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post;

final class ByPersonMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByPersonMetadataRequest2Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByPersonMetadataRequest2Variant2\Request2Variant2Enum::class];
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
