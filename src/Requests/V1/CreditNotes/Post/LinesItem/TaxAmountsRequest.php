<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\CreditNotes\Post\LinesItem;

final class TaxAmountsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\AmountsVariant1Collection::class, \StripeSDK\Enums\AmountsVariant2Enum::class];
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
