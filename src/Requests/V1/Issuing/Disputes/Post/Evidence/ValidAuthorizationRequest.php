<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Disputes\Post\Evidence;

final class ValidAuthorizationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\AuthorizationVariant1Request::class, \StripeSDK\Enums\AuthorizationVariant2Enum::class];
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
