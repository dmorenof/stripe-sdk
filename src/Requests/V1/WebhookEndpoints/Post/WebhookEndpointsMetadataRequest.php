<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\WebhookEndpoints\Post;

final class WebhookEndpointsMetadataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\WebhookEndpointsMetadataRequestVariant1Map\Variant1MapRequest::class, \StripeSDK\Enums\WebhookEndpointsMetadataRequestVariant2\MetadataVariant2Enum::class];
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
