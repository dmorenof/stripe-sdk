<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Authorization;

final class CardholderDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Cardholder::class, 'null'];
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
                'billing',
                'created',
                'id',
                'livemode',
                'metadata',
                'name',
                'object',
                'requirements',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'issuing.cardholder',
                ],
                'status' => [
                    'active',
                    'blocked',
                    'inactive',
                ],
                'type' => [
                    'company',
                    'individual',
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
