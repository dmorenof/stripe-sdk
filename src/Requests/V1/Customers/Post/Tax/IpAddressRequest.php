<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\Post\Tax;

final class IpAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\IpAddressRequestVariant2\AddressVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
