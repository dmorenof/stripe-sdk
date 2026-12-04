<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequest4Variant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequest4Variant1\Request4Variant1Request::class, \StripeSDK\Enums\RegisteredAddressRequest4Variant2\Request4Variant2Enum::class];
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
