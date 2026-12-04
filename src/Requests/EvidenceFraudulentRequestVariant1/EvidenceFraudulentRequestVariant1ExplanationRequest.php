<?php

declare(strict_types=1);

namespace StripeSDK\Requests\EvidenceFraudulentRequestVariant1;

final class EvidenceFraudulentRequestVariant1ExplanationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EvidenceFraudulentRequestVariant1ExplanationRequestVariant2\ExplanationVariant2Enum::class];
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
