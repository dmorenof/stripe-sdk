<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\Post;

final class ByTransactionMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByTransactionMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByTransactionMetadataRequestVariant2\MetadataVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
