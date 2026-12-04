<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsSwishRequest3Variant1;

final class OptionsSwishRequest3Variant1ReferenceRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishRequest3Variant1ReferenceRequestVariant2\ReferenceVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
