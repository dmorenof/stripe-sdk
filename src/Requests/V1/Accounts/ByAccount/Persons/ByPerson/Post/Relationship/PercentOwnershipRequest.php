<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post\Relationship;

final class PercentOwnershipRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['float', \StripeSDK\Enums\PercentOwnershipRequest6Variant2\Request6Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'number',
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
