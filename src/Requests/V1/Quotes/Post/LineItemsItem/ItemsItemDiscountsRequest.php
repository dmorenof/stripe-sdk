<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Quotes\Post\LineItemsItem;

final class ItemsItemDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsRequest6Variant1Array\Request6Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsRequest6Variant2\Request6Variant2Enum::class];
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
