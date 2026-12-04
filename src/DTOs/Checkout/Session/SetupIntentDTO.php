<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout\Session;

final class SetupIntentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Setup\Intent::class, 'null'];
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
                'payment_method_types',
                'status',
                'usage',
            ],
            'enum' => [
                'object' => [
                    'setup_intent',
                ],
                'status' => [
                    'canceled',
                    'processing',
                    'requires_action',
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
