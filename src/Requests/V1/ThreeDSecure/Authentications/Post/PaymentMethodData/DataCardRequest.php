<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\ThreeDSecure\Authentications\Post\PaymentMethodData;

final class DataCardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DataCardRequestVariant1\CardVariant1Request::class, \StripeSDK\Requests\DataCardRequestVariant2\CardVariant2Request::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'exp_month',
                'exp_year',
                'number',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'token',
            ],
        ],
    ];
}
