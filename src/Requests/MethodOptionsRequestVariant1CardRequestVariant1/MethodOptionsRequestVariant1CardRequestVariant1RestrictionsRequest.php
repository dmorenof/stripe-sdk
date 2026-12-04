<?php

declare(strict_types=1);

namespace StripeSDK\Requests\MethodOptionsRequestVariant1CardRequestVariant1;

final class MethodOptionsRequestVariant1CardRequestVariant1RestrictionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\RestrictionsVariant1Request::class, \StripeSDK\Enums\RestrictionsVariant2Enum::class];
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
