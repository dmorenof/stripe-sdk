<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\Post\PaymentMethodOptions;

final class WechatPayRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\WechatPayRequestVariant1\PayVariant1Request::class, \StripeSDK\Enums\WechatPayRequestVariant2\PayVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'client' => [
                    'android',
                    'ios',
                    'web',
                ],
                'setup_future_usage' => [
                    'none',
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
