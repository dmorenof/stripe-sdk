<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentLinks\Post\CustomText;

final class ServiceAcceptanceRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ServiceAcceptanceRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\ServiceAcceptanceRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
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
