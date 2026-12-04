<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsPaytoRequest7Variant1\MandateOptions;

final class OptionsAmountRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\OptionsAmountRequest4Variant2\Request4Variant2Enum::class];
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
