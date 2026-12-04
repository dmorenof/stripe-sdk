<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout\Session;

final class CustomerDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Customer::class, \StripeSDK\DTOs\Deleted\Customer::class, 'null'];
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
            ],
            'enum' => [
                'object' => [
                    'customer',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'id',
                'object',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'object' => [
                    'customer',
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
