<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\FeeRefund;

final class FeeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\ApplicationFee::class];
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
                'account',
                'amount',
                'amount_refunded',
                'application',
                'charge',
                'created',
                'currency',
                'id',
                'livemode',
                'object',
                'refunded',
                'refunds',
            ],
            'enum' => [
                'object' => [
                    'application_fee',
                ],
            ],
        ],
    ];
}
