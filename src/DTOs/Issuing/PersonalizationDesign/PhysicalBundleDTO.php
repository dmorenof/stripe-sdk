<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\PersonalizationDesign;

final class PhysicalBundleDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\PhysicalBundle::class];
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
                'features',
                'id',
                'livemode',
                'name',
                'object',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'issuing.physical_bundle',
                ],
                'status' => [
                    'active',
                    'inactive',
                    'review',
                ],
                'type' => [
                    'custom',
                    'standard',
                ],
            ],
        ],
    ];
}
