<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Products\Post\DefaultPriceData\CurrencyOptionsValue\TiersItem;

final class UpToRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\UpToRequest5Variant1\Request5Variant1Enum::class, 'int'];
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
