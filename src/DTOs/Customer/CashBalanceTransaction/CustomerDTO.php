<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Customer\CashBalanceTransaction;

final class CustomerDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Customer::class];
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
    ];
}
