<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BillingPortal\Session;

final class ConfigurationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\BillingPortal\Configuration::class];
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
                'business_profile',
                'created',
                'features',
                'id',
                'is_default',
                'livemode',
                'login_page',
                'object',
                'updated',
            ],
            'enum' => [
                'object' => [
                    'billing_portal.configuration',
                ],
            ],
        ],
    ];
}
