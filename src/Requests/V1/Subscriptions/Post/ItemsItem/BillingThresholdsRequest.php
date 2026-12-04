<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\Post\ItemsItem;

final class BillingThresholdsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\BillingThresholdsRequest17Variant1\Request17Variant1Request::class, \StripeSDK\Enums\BillingThresholdsRequest17Variant2\Request17Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'usage_gte',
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
