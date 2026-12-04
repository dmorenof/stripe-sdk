<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Confirm\Post;

final class MandateDataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\MandateDataRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\MandateDataRequest2Variant2\Request2Variant2Enum::class, \StripeSDK\Requests\Request2Variant3Request::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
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
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
            ],
        ],
    ];
}
