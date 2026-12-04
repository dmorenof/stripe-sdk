<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\Post\InvoiceSettings;

final class RenderingOptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RenderingOptionsRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\RenderingOptionsRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'amount_tax_display' => [
                    '',
                    'exclude_tax',
                    'include_inclusive_tax',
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
