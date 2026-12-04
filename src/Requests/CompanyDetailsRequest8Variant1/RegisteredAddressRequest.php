<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequest8Variant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequest8Variant1\Request8Variant1Request::class, \StripeSDK\Enums\RegisteredAddressRequest8Variant2\Request8Variant2Enum::class];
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
