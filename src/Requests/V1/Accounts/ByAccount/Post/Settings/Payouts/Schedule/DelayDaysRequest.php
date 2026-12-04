<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Post\Settings\Payouts\Schedule;

final class DelayDaysRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\Request2Variant1Enum::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'minimum',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
