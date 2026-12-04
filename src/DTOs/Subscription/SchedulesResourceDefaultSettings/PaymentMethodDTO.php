<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Subscription\SchedulesResourceDefaultSettings;

final class PaymentMethodDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Payment\Method::class, 'null'];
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
                'billing_details',
                'created',
                'id',
                'livemode',
                'object',
                'type',
            ],
            'enum' => [
                'allow_redisplay' => [
                    'always',
                    'limited',
                    'unspecified',
                ],
                'object' => [
                    'payment_method',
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
