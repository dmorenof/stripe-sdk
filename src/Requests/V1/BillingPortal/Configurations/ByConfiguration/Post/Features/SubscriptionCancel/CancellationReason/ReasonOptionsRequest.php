<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason;

final class ReasonOptionsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ReasonOptionsRequest2Variant1Array\Request2Variant1Collection::class, \StripeSDK\Enums\ReasonOptionsRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'string',
                ],
                'rules' => [
                    'enum' => [
                        'customer_service',
                        'low_quality',
                        'missing_features',
                        'other',
                        'switched_service',
                        'too_complex',
                        'too_expensive',
                        'unused',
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
