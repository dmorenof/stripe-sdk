<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\BalanceSettings\Post\Payments\SettlementTiming;

final class StartDayRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DayVariant1Request::class, \StripeSDK\Enums\DayVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
