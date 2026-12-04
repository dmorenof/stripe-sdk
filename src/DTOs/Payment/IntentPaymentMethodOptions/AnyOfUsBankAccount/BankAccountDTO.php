<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\IntentPaymentMethodOptions\AnyOfUsBankAccount;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Payment\IntentPaymentMethodOptionsUsBankAccount::class, \StripeSDK\DTOs\Payment\IntentTypeSpecificPaymentMethodOptionsClient::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'setup_future_usage' => [
                    'none',
                    'off_session',
                    'on_session',
                ],
                'transaction_purpose' => [
                    'goods',
                    'other',
                    'services',
                    'unspecified',
                ],
                'verification_method' => [
                    'automatic',
                    'instant',
                    'microdeposits',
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
