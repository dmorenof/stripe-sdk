<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Tax\Registrations\ById\Post;

final class ExpiresAtRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\ExpiresAtRequest6Variant1\Request6Variant1Enum::class, 'int', \StripeSDK\Enums\Request6Variant3Enum::class];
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
