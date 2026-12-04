<?php

declare(strict_types=1);

namespace StripeSDK\Requests\ShippingDetailsRequestVariant1;

final class ShippingDetailsRequestVariant1PhoneRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ShippingDetailsRequestVariant1PhoneRequestVariant2\PhoneVariant2Enum::class];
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
