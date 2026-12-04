<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Subscription\SchedulesResourceDefaultSettings;

final class OnBehalfDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Account::class, 'null'];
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
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'account',
                ],
                'type' => [
                    'custom',
                    'express',
                    'none',
                    'standard',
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
