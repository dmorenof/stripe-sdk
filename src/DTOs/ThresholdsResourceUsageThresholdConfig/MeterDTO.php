<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ThresholdsResourceUsageThresholdConfig;

final class MeterDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Billing\Meter::class];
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
                'customer_mapping',
                'default_aggregation',
                'display_name',
                'event_name',
                'id',
                'livemode',
                'object',
                'status',
                'status_transitions',
                'updated',
                'value_settings',
            ],
            'enum' => [
                'object' => [
                    'billing.meter',
                ],
                'status' => [
                    'active',
                    'inactive',
                ],
            ],
        ],
    ];
}
