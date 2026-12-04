<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BillingPortal\Configuration;

final class ApplicationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Application::class, \StripeSDK\DTOs\Deleted\Application::class, 'null'];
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
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'application',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'id',
                'object',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'object' => [
                    'application',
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
