<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\BySubscriptionExposedId\Post;

final class InvoiceIntervalRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\InvoiceIntervalRequest4Variant1\Request4Variant1Request::class, \StripeSDK\Enums\InvoiceIntervalRequest4Variant2\Request4Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'interval',
            ],
            'enum' => [
                'interval' => [
                    'day',
                    'month',
                    'week',
                    'year',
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
