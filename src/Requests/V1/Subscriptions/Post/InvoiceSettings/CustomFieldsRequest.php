<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\Post\InvoiceSettings;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request17Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest17Variant2\Request17Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
