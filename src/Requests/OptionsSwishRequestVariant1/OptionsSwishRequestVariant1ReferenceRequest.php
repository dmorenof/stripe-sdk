<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsSwishRequestVariant1;

final class OptionsSwishRequestVariant1ReferenceRequest extends \Dmorenof\SdkRuntime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishRequestVariant1ReferenceRequestVariant2\ReferenceVariant2Enum::class];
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
