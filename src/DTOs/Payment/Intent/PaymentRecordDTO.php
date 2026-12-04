<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\Intent;

final class PaymentRecordDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Payment\Record::class, 'null'];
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
                'amount_authorized',
                'amount_canceled',
                'amount_failed',
                'amount_guaranteed',
                'amount_refunded',
                'amount_requested',
                'created',
                'id',
                'livemode',
                'metadata',
                'object',
                'processor_details',
                'reported_by',
            ],
            'enum' => [
                'object' => [
                    'payment_record',
                ],
                'reported_by' => [
                    'self',
                    'stripe',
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
