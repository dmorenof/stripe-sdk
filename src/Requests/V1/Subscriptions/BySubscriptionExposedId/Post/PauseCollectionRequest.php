<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\BySubscriptionExposedId\Post;

final class PauseCollectionRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\PauseCollectionRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\PauseCollectionRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'behavior',
            ],
            'enum' => [
                'behavior' => [
                    'keep_as_draft',
                    'mark_uncollectible',
                    'void',
                ],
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
