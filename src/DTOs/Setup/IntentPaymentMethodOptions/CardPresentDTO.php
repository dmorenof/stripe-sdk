<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Setup\IntentPaymentMethodOptions;

final class CardPresentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Setup\IntentPaymentMethodOptionsCardPresent::class, \StripeSDK\DTOs\Setup\IntentTypeSpecificPaymentMethodOptionsClient::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'verification_method' => [
                    'automatic',
                    'instant',
                    'microdeposits',
                ],
            ],
        ],
    ];
}
