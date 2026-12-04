<?php

declare(strict_types=1);

namespace StripeSDK\Requests\AmountDetailsRequestVariant1;

final class AmountDetailsRequestVariant1TaxRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\AmountDetailsRequestVariant1TaxRequestVariant1\TaxVariant1Request::class, \StripeSDK\Enums\AmountDetailsRequestVariant1TaxRequestVariant2\TaxVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'total_tax_amount',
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
