<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Get\Query;

final class QueryCreatedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO23Variant1DTO::class, 'int'];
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
