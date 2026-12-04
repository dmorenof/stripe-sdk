<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Refunds\Post;

final class RefundsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RefundsMetadataRequest2Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\RefundsMetadataRequest2Variant2\Request2Variant2Enum::class];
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
