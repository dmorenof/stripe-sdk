<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\BySubscriptionExposedId\Post;

final class BillingSchedulesRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\BillingSchedulesRequest2Variant1Array\Request2Variant1Collection::class, \StripeSDK\Enums\BillingSchedulesRequest2Variant2\Request2Variant2Enum::class];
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
