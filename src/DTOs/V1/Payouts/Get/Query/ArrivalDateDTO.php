<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Payouts\Get\Query;

final class ArrivalDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ArrivalDateDTOVariant1\DateDTOVariant1DTO::class, 'int'];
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
