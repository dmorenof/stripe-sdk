<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\Post;

final class CustomersAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CustomersAddressRequestVariant1\AddressVariant1Request::class, \StripeSDK\Enums\CustomersAddressRequestVariant2\AddressVariant2Enum::class];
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
