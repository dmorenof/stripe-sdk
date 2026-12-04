<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\Get\Query;

final class QueryAmountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AmountDTOVariant1DTO::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
