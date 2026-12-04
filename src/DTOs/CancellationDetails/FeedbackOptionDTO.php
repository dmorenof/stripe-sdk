<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CancellationDetails;

final class FeedbackOptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Billing\FeedbackOption::class, 'null'];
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
                'description',
                'id',
                'livemode',
                'object',
                'status',
                'status_transitions',
            ],
            'enum' => [
                'object' => [
                    'billing.feedback_option',
                ],
                'status' => [
                    'active',
                    'inactive',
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
