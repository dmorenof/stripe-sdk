<?php

declare(strict_types=1);

namespace StripeSDK\Requests\VerifoneUx700RequestVariant1;

final class VerifoneUx700RequestVariant1SplashscreenRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\VerifoneUx700RequestVariant1SplashscreenRequestVariant2\SplashscreenVariant2Enum::class];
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
