<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsSwishRequest2Variant1;

final class OptionsSwishRequest2Variant1ReferenceRequest extends \Dmorenof\SdkRuntime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishRequest2Variant1ReferenceRequestVariant2\ReferenceVariant2Enum::class];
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
