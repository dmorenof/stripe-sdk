<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ShippingRate;

final class TaxCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\TaxCode::class, 'null'];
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
                'description',
                'id',
                'name',
                'object',
            ],
            'enum' => [
                'object' => [
                    'tax_code',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
