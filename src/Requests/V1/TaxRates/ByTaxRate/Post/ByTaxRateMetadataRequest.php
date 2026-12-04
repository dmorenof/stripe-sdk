<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\TaxRates\ByTaxRate\Post;

final class ByTaxRateMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByTaxRateMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByTaxRateMetadataRequestVariant2\MetadataVariant2Enum::class];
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
