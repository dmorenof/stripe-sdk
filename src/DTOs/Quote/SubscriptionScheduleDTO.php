<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Quote;

final class SubscriptionScheduleDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Subscription\Schedule::class, 'null'];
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
                'billing_mode',
                'created',
                'customer',
                'default_settings',
                'end_behavior',
                'id',
                'livemode',
                'object',
                'phases',
                'status',
            ],
            'enum' => [
                'end_behavior' => [
                    'cancel',
                    'none',
                    'release',
                    'renew',
                ],
                'object' => [
                    'subscription_schedule',
                ],
                'status' => [
                    'active',
                    'canceled',
                    'completed',
                    'not_started',
                    'released',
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
