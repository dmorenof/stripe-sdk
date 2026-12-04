<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Get\Query;

final class QueryCreatedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO32Variant1DTO::class, 'int'];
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
