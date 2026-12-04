<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query;

final class EffectiveAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\EffectiveAtDTOVariant1\AtDTOVariant1DTO::class, 'int'];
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
