<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\ItemsItem;

final class ItemsItemDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsRequest4Variant1Array\Request4Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsRequest4Variant2\Request4Variant2Enum::class];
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
