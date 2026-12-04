<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentMethods\Post;

final class PaymentMethodsCardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\PaymentMethodsCardRequestVariant1\CardVariant1Request::class, \StripeSDK\Requests\CardVariant2Request::class];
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
