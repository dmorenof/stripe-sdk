<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem;

final class TaxAmountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\TaxAmountsRequest4Variant1Array\Request4Variant1Collection::class, \StripeSDK\Enums\TaxAmountsRequest4Variant2\Request4Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'amount',
                    'tax_rate_data',
                    'taxable_amount',
                ],
                'enum' => [
                    'taxability_reason' => [
                        'customer_exempt',
                        'not_collecting',
                        'not_subject_to_tax',
                        'not_supported',
                        'portion_product_exempt',
                        'portion_reduced_rated',
                        'portion_standard_rated',
                        'product_exempt',
                        'product_exempt_holiday',
                        'proportionally_rated',
                        'reduced_rated',
                        'reverse_charge',
                        'standard_rated',
                        'taxable_basis_reduced',
                        'zero_rated',
                    ],
                ],
                'deep' => [
                    'tax_rate_data' => [
                        'json' => [
                            'object',
                        ],
                        'required' => [
                            'display_name',
                            'inclusive',
                            'percentage',
                        ],
                        'enum' => [
                            'jurisdiction_level' => [
                                'city',
                                'country',
                                'county',
                                'district',
                                'multiple',
                                'state',
                            ],
                            'tax_type' => [
                                'amusement_tax',
                                'communications_tax',
                                'digital_excise_tax',
                                'gst',
                                'hst',
                                'igst',
                                'jct',
                                'lease_tax',
                                'mass_transit_parking_tax',
                                'parking_tax',
                                'pst',
                                'qst',
                                'retail_delivery_fee',
                                'rst',
                                'sales_tax',
                                'service_tax',
                                'utility_users_tax',
                                'vat',
                            ],
                        ],
                    ],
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
