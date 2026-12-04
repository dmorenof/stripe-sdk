<?php

declare(strict_types=1);

namespace StripeSDK\Requests\AmountDetailsRequest2Variant1;

final class AmountDetailsRequest2Variant1ShippingRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\AmountDetailsRequest2Variant1ShippingRequestVariant1\ShippingVariant1Request::class, \StripeSDK\Enums\AmountDetailsRequest2Variant1ShippingRequestVariant2\ShippingVariant2Enum::class];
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
