<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\Post\Individual;

final class IndividualMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\Variant1MapRequest::class, \StripeSDK\Enums\MetadataVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
