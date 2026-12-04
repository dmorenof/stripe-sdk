<?php

declare(strict_types=1);

namespace StripeSDK\Requests\ValidAuthorizationRequest2Variant1;

final class ValidAuthorizationRequest2Variant1ExplanationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ValidAuthorizationRequest2Variant1ExplanationRequestVariant2\ExplanationVariant2Enum::class];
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
