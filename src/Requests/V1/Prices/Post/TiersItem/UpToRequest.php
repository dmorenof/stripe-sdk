<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Prices\Post\TiersItem;

final class UpToRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\UpToRequest3Variant1\Request3Variant1Enum::class, 'int'];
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
