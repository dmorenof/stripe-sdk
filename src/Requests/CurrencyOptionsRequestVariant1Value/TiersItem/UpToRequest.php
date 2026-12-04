<?php

declare(strict_types=1);

namespace StripeSDK\Requests\CurrencyOptionsRequestVariant1Value\TiersItem;

final class UpToRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\UpToRequest4Variant1\Request4Variant1Enum::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'inf',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
