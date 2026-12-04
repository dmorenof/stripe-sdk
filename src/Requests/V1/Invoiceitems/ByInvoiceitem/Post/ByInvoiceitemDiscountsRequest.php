<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoiceitems\ByInvoiceitem\Post;

final class ByInvoiceitemDiscountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ByInvoiceitemDiscountsRequestVariant1Array\DiscountsVariant1Collection::class, \StripeSDK\Enums\ByInvoiceitemDiscountsRequestVariant2\DiscountsVariant2Enum::class];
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
