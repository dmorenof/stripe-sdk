<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Terminal\Locations\ByLocation\GetStatus200;

final class ByLocationGetStatus200Response extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Terminal\Location::class, \StripeSDK\DTOs\DeletedTerminal\Location::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'address',
                'display_name',
                'id',
                'livemode',
                'metadata',
                'object',
            ],
            'enum' => [
                'object' => [
                    'terminal.location',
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
                    'terminal.location',
                ],
            ],
        ],
    ];
}
