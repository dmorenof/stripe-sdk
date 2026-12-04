<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions\Post\ItemsItem;

final class ItemsItemDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsRequest10Variant1Array\Request10Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsRequest10Variant2\Request10Variant2Enum::class];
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
