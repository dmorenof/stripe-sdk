<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Tax\Registrations\ById\Post;

final class ActiveFromRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\ActiveFromRequest2Variant1\Request2Variant1Enum::class, 'int'];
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
    ];
}
