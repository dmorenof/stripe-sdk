<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\InvoicePayments\Get\Query;

final class QueryCreatedDTO extends \Dmorenof\SdkRuntime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO18Variant1DTO::class, 'int'];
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
