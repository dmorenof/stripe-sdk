<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Terminal\Configurations\ByConfiguration\GetStatus200;

final class ByConfigurationGetStatus200Response extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Terminal\Configuration::class, \StripeSDK\DTOs\DeletedTerminal\Configuration::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'livemode',
                'object',
            ],
            'enum' => [
                'object' => [
                    'terminal.configuration',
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
                    'terminal.configuration',
                ],
            ],
        ],
    ];
}
