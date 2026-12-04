<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Disputes\Post\Evidence;

final class AsDescribedRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DescribedVariant1Request::class, \StripeSDK\Enums\DescribedVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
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
