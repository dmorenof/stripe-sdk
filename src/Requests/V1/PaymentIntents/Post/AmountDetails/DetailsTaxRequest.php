<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\Post\AmountDetails;

final class DetailsTaxRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\TaxVariant1Request::class, \StripeSDK\Enums\TaxVariant2Enum::class];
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
