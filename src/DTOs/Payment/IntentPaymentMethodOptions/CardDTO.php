<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\IntentPaymentMethodOptions;

final class CardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Payment\IntentPaymentMethodOptionsCard::class, \StripeSDK\DTOs\Payment\IntentTypeSpecificPaymentMethodOptionsClient::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    'manual',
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
                'setup_future_usage' => [
                    'none',
                    'off_session',
                    'on_session',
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
