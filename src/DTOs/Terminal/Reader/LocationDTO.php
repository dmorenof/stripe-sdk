<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal\Reader;

final class LocationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Terminal\Location::class, 'null'];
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
                'null',
            ],
        ],
    ];
}
