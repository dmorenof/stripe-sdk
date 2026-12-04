<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\Post\BusinessProfile;

final class SupportUrlRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\SupportUrlRequestVariant2\UrlVariant2Enum::class];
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
