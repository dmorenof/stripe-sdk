<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\BillingPortal\Configurations\ByConfiguration\Post\BusinessProfile;

final class ServiceUrlRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ServiceUrlRequestVariant2\UrlVariant2Enum::class];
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
