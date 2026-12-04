<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Card;

final class ReplacementForDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Card::class, 'null'];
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
                'brand',
                'cardholder',
                'created',
                'currency',
                'exp_month',
                'exp_year',
                'id',
                'last4',
                'livemode',
                'metadata',
                'object',
                'spending_controls',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'issuing.card',
                ],
                'status' => [
                    'active',
                    'canceled',
                    'inactive',
                ],
                'type' => [
                    'physical',
                    'virtual',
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
