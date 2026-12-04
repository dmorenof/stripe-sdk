<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Billing\BillResourceInvoicingTaxesTaxRateDetails;

final class TaxRateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\TaxRate::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'active',
                'created',
                'display_name',
                'id',
                'inclusive',
                'livemode',
                'object',
                'percentage',
            ],
            'enum' => [
                'object' => [
                    'tax_rate',
                ],
            ],
        ],
    ];
}
