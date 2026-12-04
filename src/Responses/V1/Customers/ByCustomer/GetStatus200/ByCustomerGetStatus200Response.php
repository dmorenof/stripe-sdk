<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Customers\ByCustomer\GetStatus200;

final class ByCustomerGetStatus200Response extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Customer::class, \StripeSDK\DTOs\Deleted\Customer::class];
    protected const array SELECTOR = [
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
    ];
}
