<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\MethodDetailsPaymentRecordBancontact;

final class DebitMandateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Mandate::class, 'null'];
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
                'customer_acceptance',
                'id',
                'livemode',
                'object',
                'payment_method',
                'payment_method_details',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'mandate',
                ],
                'status' => [
                    'active',
                    'inactive',
                    'pending',
                ],
                'type' => [
                    'multi_use',
                    'single_use',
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
