<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequestVariant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequestVariant1\AddressVariant1Request::class, \StripeSDK\Enums\RegisteredAddressRequestVariant2\AddressVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
