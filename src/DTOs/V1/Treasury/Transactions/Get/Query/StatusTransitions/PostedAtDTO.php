<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitions;

final class PostedAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PostedAtDTOVariant1\AtDTOVariant1DTO::class, 'int'];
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
