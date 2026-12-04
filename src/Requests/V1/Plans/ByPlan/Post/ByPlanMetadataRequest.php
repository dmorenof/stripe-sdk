<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Plans\ByPlan\Post;

final class ByPlanMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByPlanMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\ByPlanMetadataRequestVariant2\MetadataVariant2Enum::class];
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
