<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\Post;

final class InvoiceIntervalRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\InvoiceIntervalRequest3Variant1\Request3Variant1Request::class, \StripeSDK\Enums\InvoiceIntervalRequest3Variant2\Request3Variant2Enum::class];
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
