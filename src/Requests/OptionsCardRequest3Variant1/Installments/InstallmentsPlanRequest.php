<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsCardRequest3Variant1\Installments;

final class InstallmentsPlanRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\PlanVariant1Request::class, \StripeSDK\Enums\PlanVariant2Enum::class];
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
