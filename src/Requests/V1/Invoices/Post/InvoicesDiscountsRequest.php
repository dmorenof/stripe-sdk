<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\Post;

final class InvoicesDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\InvoicesDiscountsRequestVariant1Array\DiscountsVariant1Collection::class, \StripeSDK\Enums\InvoicesDiscountsRequestVariant2\DiscountsVariant2Enum::class];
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
