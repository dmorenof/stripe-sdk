<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Card;

final class PersonalizationDesignDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\PersonalizationDesign::class, 'null'];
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
                'created',
                'id',
                'livemode',
                'metadata',
                'object',
                'physical_bundle',
                'preferences',
                'rejection_reasons',
                'status',
            ],
            'enum' => [
                'object' => [
                    'issuing.personalization_design',
                ],
                'status' => [
                    'active',
                    'inactive',
                    'rejected',
                    'review',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
