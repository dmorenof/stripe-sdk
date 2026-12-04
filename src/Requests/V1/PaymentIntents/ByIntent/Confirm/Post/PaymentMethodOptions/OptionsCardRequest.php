<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

final class OptionsCardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\OptionsCardRequest7Variant1\Request7Variant1Request::class, \StripeSDK\Enums\OptionsCardRequest7Variant2\Request7Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    '',
                    'manual',
                ],
                'network' => [
                    'amex',
                    'cartes_bancaires',
                    'diners',
                    'discover',
                    'eftpos_au',
                    'girocard',
                    'interac',
                    'jcb',
                    'link',
                    'mastercard',
                    'unionpay',
                    'unknown',
                    'visa',
                ],
                'request_extended_authorization' => [
                    'if_available',
                    'never',
                ],
                'request_incremental_authorization' => [
                    'if_available',
                    'never',
                ],
                'request_multicapture' => [
                    'if_available',
                    'never',
                ],
                'request_overcapture' => [
                    'if_available',
                    'never',
                ],
                'request_three_d_secure' => [
                    'any',
                    'automatic',
                    'challenge',
                ],
                'setup_future_usage' => [
                    '',
                    'none',
                    'off_session',
                    'on_session',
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
