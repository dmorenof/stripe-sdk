<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SubscriptionItems\Post;

final class SubscriptionItemsDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\SubscriptionItemsDiscountsRequestVariant1Array\DiscountsVariant1Collection::class, \StripeSDK\Enums\SubscriptionItemsDiscountsRequestVariant2\DiscountsVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
