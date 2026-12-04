<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Refunds\ByRefund\Post;

final class ByRefundMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByRefundMetadataRequest2Variant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByRefundMetadataRequest2Variant2\Request2Variant2Enum::class];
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
