<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\SubscriptionsResource\SubscriptionInvoiceSettings;

final class TaxIdsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\TaxId::class, \StripeSDK\DTOs\Deleted\TaxId::class];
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
                'type',
                'value',
            ],
            'enum' => [
                'object' => [
                    'tax_id',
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
                    'tax_id',
                ],
            ],
        ],
    ];
}
