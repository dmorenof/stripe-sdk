<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Entitlements\Features\ById\Post;

final class ByIdMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByIdMetadataRequest7Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByIdMetadataRequest7Variant2\Request7Variant2Enum::class];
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
