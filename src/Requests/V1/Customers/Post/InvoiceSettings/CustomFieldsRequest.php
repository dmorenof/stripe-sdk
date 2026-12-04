<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\Post\InvoiceSettings;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\CustomFieldsRequest2Variant1Array\Request2Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest2Variant2\Request2Variant2Enum::class];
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
