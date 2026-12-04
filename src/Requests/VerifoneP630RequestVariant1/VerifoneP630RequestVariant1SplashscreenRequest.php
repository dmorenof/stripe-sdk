<?php

declare(strict_types=1);

namespace StripeSDK\Requests\VerifoneP630RequestVariant1;

final class VerifoneP630RequestVariant1SplashscreenRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\VerifoneP630RequestVariant1SplashscreenRequestVariant2\SplashscreenVariant2Enum::class];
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
