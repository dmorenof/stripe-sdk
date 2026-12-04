<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payout;

final class OriginalPayoutDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Payout::class, 'null'];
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
                'arrival_date',
                'automatic',
                'created',
                'currency',
                'id',
                'livemode',
                'method',
                'object',
                'reconciliation_status',
                'source_type',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'payout',
                ],
                'reconciliation_status' => [
                    'completed',
                    'in_progress',
                    'not_applicable',
                ],
                'type' => [
                    'bank_account',
                    'card',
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
