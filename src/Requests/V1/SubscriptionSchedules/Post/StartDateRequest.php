<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SubscriptionSchedules\Post;

final class StartDateRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\StartDateRequest6Variant2\Request6Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'now',
                ],
            ],
        ],
    ];
}
