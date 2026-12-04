<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Billing\CreditBalanceTransaction;

final class TestClockDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\TestHelpers\TestClock::class, 'null'];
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
                'deletes_after',
                'frozen_time',
                'id',
                'livemode',
                'object',
                'status',
                'status_details',
            ],
            'enum' => [
                'object' => [
                    'test_helpers.test_clock',
                ],
                'status' => [
                    'advancing',
                    'internal_failure',
                    'ready',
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
