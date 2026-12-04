<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\Post;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request6Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest6Variant2\Request6Variant2Enum::class];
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
