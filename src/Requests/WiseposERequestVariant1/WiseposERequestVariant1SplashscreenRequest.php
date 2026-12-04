<?php

declare(strict_types=1);

namespace StripeSDK\Requests\WiseposERequestVariant1;

final class WiseposERequestVariant1SplashscreenRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\WiseposERequestVariant1SplashscreenRequestVariant2\SplashscreenVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
