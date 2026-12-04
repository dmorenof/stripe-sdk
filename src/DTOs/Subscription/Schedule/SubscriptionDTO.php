<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Subscription\Schedule;

final class SubscriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Subscription::class, 'null'];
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
                'automatic_tax',
                'billing_cycle_anchor',
                'billing_mode',
                'billing_schedules',
                'cancel_at_period_end',
                'collection_method',
                'created',
                'currency',
                'customer',
                'discounts',
                'id',
                'invoice_settings',
                'items',
                'livemode',
                'metadata',
                'object',
                'start_date',
                'status',
            ],
            'enum' => [
                'collection_method' => [
                    'charge_automatically',
                    'send_invoice',
                ],
                'object' => [
                    'subscription',
                ],
                'status' => [
                    'active',
                    'canceled',
                    'incomplete',
                    'incomplete_expired',
                    'past_due',
                    'paused',
                    'trialing',
                    'unpaid',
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
