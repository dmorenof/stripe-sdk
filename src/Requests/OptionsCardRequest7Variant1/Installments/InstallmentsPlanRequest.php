<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsCardRequest7Variant1\Installments;

final class InstallmentsPlanRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\InstallmentsPlanRequest5Variant1\Request5Variant1Request::class, \StripeSDK\Enums\InstallmentsPlanRequest5Variant2\Request5Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'interval' => [
                    'month',
                ],
                'type' => [
                    'bonus',
                    'fixed_count',
                    'revolving',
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
