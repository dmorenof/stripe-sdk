<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\IntentPaymentMethodOptions;

final class NaverPayDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Payment\FlowsPrivatePaymentMethodsNaverPayPaymentMethodOptions::class, \StripeSDK\DTOs\Payment\IntentTypeSpecificPaymentMethodOptionsClient::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    'manual',
                ],
                'setup_future_usage' => [
                    'none',
                    'off_session',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    'automatic_delayed',
                    'manual',
                    'manual_preferred',
                ],
                'setup_future_usage' => [
                    'none',
                    'off_session',
                    'on_session',
                ],
                'verification_method' => [
                    'automatic',
                    'instant',
                    'microdeposits',
                ],
            ],
        ],
    ];
}
