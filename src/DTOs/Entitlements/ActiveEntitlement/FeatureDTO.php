<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Entitlements\ActiveEntitlement;

final class FeatureDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Entitlements\Feature::class];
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
                'object',
            ],
            'required' => [
                'active',
                'id',
                'livemode',
                'lookup_key',
                'metadata',
                'name',
                'object',
            ],
            'enum' => [
                'object' => [
                    'entitlements.feature',
                ],
            ],
        ],
    ];
}
