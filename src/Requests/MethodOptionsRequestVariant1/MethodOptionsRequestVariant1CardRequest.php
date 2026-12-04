<?php

declare(strict_types=1);

namespace StripeSDK\Requests\MethodOptionsRequestVariant1;

final class MethodOptionsRequestVariant1CardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\MethodOptionsRequestVariant1CardRequestVariant1\CardVariant1Request::class, \StripeSDK\Enums\MethodOptionsRequestVariant1CardRequestVariant2\CardVariant2Enum::class];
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
