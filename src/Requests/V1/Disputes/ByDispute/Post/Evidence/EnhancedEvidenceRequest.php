<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Disputes\ByDispute\Post\Evidence;

final class EnhancedEvidenceRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\EnhancedEvidenceRequest2Variant1\Request2Variant1Request::class, \StripeSDK\Enums\EnhancedEvidenceRequest2Variant2\Request2Variant2Enum::class];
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
