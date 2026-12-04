<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Prices\ByPrice\Post;

final class CurrencyOptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CurrencyOptionsRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\CurrencyOptionsRequestVariant2\OptionsVariant2Enum::class];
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
