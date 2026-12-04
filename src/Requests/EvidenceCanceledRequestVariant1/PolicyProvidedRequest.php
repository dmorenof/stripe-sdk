<?php

declare(strict_types=1);

namespace StripeSDK\Requests\EvidenceCanceledRequestVariant1;

final class PolicyProvidedRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['bool', \StripeSDK\Enums\ProvidedVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'boolean',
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
