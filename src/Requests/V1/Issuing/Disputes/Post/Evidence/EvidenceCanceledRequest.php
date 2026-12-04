<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Disputes\Post\Evidence;

final class EvidenceCanceledRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CanceledVariant1Request::class, \StripeSDK\Enums\CanceledVariant2Enum::class];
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
