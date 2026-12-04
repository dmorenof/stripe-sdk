<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\Post\AmountDetails;

final class DetailsShippingRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DetailsShippingRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\DetailsShippingRequest2Variant2\Request2Variant2Enum::class];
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
