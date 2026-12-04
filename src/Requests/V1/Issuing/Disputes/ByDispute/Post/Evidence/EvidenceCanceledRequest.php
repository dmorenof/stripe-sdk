<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Disputes\ByDispute\Post\Evidence;

final class EvidenceCanceledRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\EvidenceCanceledRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\EvidenceCanceledRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'product_type' => [
                    '',
                    'merchandise',
                    'service',
                ],
                'return_status' => [
                    '',
                    'merchant_rejected',
                    'successful',
                ],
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
