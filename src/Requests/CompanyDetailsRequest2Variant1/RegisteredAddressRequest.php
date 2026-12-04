<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequest2Variant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\RegisteredAddressRequest2Variant2\Request2Variant2Enum::class];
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
