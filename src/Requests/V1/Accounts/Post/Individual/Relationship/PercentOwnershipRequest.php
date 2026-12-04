<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\Post\Individual\Relationship;

final class PercentOwnershipRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['float', \StripeSDK\Enums\OwnershipVariant2Enum::class];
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
