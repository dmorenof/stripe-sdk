<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentMethods\Post\BillingDetails;

final class DetailsAddressRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DetailsAddressRequest5Variant1\Request5Variant1Request::class, \StripeSDK\Enums\DetailsAddressRequest5Variant2\Request5Variant2Enum::class];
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
