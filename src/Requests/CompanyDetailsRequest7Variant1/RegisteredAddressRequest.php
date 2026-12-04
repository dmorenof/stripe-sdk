<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CompanyDetailsRequest7Variant1;

final class RegisteredAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RegisteredAddressRequest7Variant1\Request7Variant1Request::class, \StripeSDK\Enums\RegisteredAddressRequest7Variant2\Request7Variant2Enum::class];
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
