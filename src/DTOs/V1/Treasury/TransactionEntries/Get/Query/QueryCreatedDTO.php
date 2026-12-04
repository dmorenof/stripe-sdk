<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query;

final class QueryCreatedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO51Variant1DTO::class, 'int'];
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
