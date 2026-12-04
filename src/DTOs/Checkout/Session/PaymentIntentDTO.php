<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout\Session;

final class PaymentIntentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Payment\Intent::class, 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'created',
                'id',
                'livemode',
                'object',
                'status',
            ],
            'enum' => [
                'capture_method' => [
                    'automatic',
                    'automatic_async',
                    'manual',
                ],
                'confirmation_method' => [
                    'automatic',
                    'manual',
                ],
                'object' => [
                    'payment_intent',
                ],
                'status' => [
                    'canceled',
                    'processing',
                    'requires_action',
                    'requires_capture',
                    'requires_confirmation',
                    'requires_payment_method',
                    'succeeded',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
