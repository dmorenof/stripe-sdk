<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request8Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest8Variant2\Request8Variant2Enum::class];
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
