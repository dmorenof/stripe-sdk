<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Get\Query;

final class QueryCreatedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO46Variant1DTO::class, 'int'];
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
