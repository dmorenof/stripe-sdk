<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\ApplicationFees\ByFee\Refunds\ById\Post;

final class ByIdMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByIdMetadataRequest3Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByIdMetadataRequest3Variant2\Request3Variant2Enum::class];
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
