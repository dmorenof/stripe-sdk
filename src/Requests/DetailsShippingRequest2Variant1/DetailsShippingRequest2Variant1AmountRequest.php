<?php

declare(strict_types=1);

namespace StripeSDK\Requests\DetailsShippingRequest2Variant1;

final class DetailsShippingRequest2Variant1AmountRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\DetailsShippingRequest2Variant1AmountRequestVariant2\AmountVariant2Enum::class];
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
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
