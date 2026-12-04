<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Billing\CreditBalanceTransaction;

final class CreditGrantDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Billing\CreditGrant::class];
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
                'amount',
                'applicability_config',
                'category',
                'created',
                'customer',
                'id',
                'livemode',
                'metadata',
                'object',
                'updated',
            ],
            'enum' => [
                'category' => [
                    'paid',
                    'promotional',
                ],
                'object' => [
                    'billing.credit_grant',
                ],
            ],
        ],
    ];
}
