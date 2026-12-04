<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsCardRequest5Variant1\Installments;

final class InstallmentsPlanRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\InstallmentsPlanRequest3Variant1\Request3Variant1Request::class, \StripeSDK\Enums\InstallmentsPlanRequest3Variant2\Request3Variant2Enum::class];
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
