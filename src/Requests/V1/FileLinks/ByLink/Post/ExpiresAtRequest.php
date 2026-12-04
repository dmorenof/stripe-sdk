<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\FileLinks\ByLink\Post;

final class ExpiresAtRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\ExpiresAtRequest2Variant1\Request2Variant1Enum::class, 'int', \StripeSDK\Enums\ExpiresAtRequest2Variant3\Request2Variant3Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'now',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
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
