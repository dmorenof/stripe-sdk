<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Authorization;

final class TokenDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Token::class, 'null'];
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
                'card',
                'created',
                'id',
                'livemode',
                'network',
                'network_updated_at',
                'object',
                'status',
            ],
            'enum' => [
                'network' => [
                    'mastercard',
                    'visa',
                ],
                'object' => [
                    'issuing.token',
                ],
                'status' => [
                    'active',
                    'deleted',
                    'requested',
                    'suspended',
                ],
                'wallet_provider' => [
                    'apple_pay',
                    'google_pay',
                    'samsung_pay',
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
