<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequest9Variant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequest9Variant1\Request9Variant1Request::class, \StripeSDK\Enums\RegisteredAddressRequest9Variant2\Request9Variant2Enum::class];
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
