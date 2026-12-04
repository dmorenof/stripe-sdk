<?php

declare(strict_types=1);

namespace StripeSDK\Requests\EvidenceOtherRequestVariant1;

final class EvidenceOtherRequestVariant1ExplanationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EvidenceOtherRequestVariant1ExplanationRequestVariant2\ExplanationVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 2500,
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
