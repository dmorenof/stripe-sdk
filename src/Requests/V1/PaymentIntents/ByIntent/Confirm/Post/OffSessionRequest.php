<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Confirm\Post;

final class OffSessionRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['bool', \StripeSDK\Enums\OffSessionRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'boolean',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'one_off',
                    'recurring',
                ],
            ],
        ],
    ];
}
