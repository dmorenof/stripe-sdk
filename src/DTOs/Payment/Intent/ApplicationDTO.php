<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\Intent;

final class ApplicationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Application::class, 'null'];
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
                'null',
            ],
        ],
    ];
}
