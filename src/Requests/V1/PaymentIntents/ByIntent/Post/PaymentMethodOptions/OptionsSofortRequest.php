<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions;

final class OptionsSofortRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\OptionsSofortRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\OptionsSofortRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'preferred_language' => [
                    '',
                    'de',
                    'en',
                    'es',
                    'fr',
                    'it',
                    'nl',
                    'pl',
                ],
                'setup_future_usage' => [
                    '',
                    'none',
                    'off_session',
                ],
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
