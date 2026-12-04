<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SubscriptionSchedules\BySchedule\Post;

final class PauseSchedulesRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\PauseSchedulesRequestVariant1Array\SchedulesVariant1Collection::class, \StripeSDK\Enums\PauseSchedulesRequestVariant2\SchedulesVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'deep' => [
                    'pause' => [
                        'json' => [
                            'object',
                        ],
                        'deep' => [
                            'pause_at' => [
                                'json' => [
                                    'object',
                                ],
                                'required' => [
                                    'type',
                                ],
                                'enum' => [
                                    'type' => [
                                        'now',
                                        'timestamp',
                                    ],
                                ],
                            ],
                            'settings' => [
                                'json' => [
                                    'object',
                                ],
                                'enum' => [
                                    'invoicing_behavior' => [
                                        'invoice',
                                        'pending_invoice_item',
                                    ],
                                    'type' => [
                                        'subscription',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
