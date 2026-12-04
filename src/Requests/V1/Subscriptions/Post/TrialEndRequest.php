<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\Post;

final class TrialEndRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\TrialEndRequest6Variant1\Request6Variant1Enum::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'now',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
