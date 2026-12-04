<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Quotes\Post\InvoiceSettings;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request11Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest11Variant2\Request11Variant2Enum::class];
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
