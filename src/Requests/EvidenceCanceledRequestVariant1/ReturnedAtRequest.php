<?php

declare(strict_types=1);

namespace StripeSDK\Requests\EvidenceCanceledRequestVariant1;

final class ReturnedAtRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\ReturnedAtRequestVariant2\AtVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
