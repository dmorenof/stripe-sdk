<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData;

final class RenderingOptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RenderingOptionsRequest5Variant1\Request5Variant1Request::class, \StripeSDK\Enums\RenderingOptionsRequest5Variant2\Request5Variant2Enum::class];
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
