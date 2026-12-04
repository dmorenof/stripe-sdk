<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Get\Query;

final class PeriodEndDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\EndDTOVariant1DTO::class, 'int'];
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
