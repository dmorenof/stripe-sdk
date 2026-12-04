<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

final class BillingSchedulesRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\SchedulesVariant1Collection::class, \StripeSDK\Enums\SchedulesVariant2Enum::class];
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
                    'applies_to' => [
                        'json' => [
                            'array',
                        ],
                        'items' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'type',
                            ],
                            'enum' => [
                                'type' => [
                                    'price',
                                ],
                            ],
                        ],
                    ],
                    'bill_until' => [
                        'json' => [
                            'object',
                        ],
                        'required' => [
                            'type',
                        ],
                        'enum' => [
                            'type' => [
                                'duration',
                                'timestamp',
                            ],
                        ],
                        'deep' => [
                            'duration' => [
                                'json' => [
                                    'object',
                                ],
                                'required' => [
                                    'interval',
                                ],
                                'enum' => [
                                    'interval' => [
                                        'day',
                                        'month',
                                        'week',
                                        'year',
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
