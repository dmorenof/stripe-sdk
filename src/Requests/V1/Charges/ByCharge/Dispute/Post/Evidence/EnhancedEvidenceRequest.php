<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Charges\ByCharge\Dispute\Post\Evidence;

final class EnhancedEvidenceRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\EvidenceVariant1Request::class, \StripeSDK\Enums\EvidenceVariant2Enum::class];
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
