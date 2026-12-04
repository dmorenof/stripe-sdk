<?php

declare(strict_types=1);

namespace StripeSDK\Requests\NotReceivedRequest2Variant1;

final class NotReceivedRequest2Variant1ExplanationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\NotReceivedRequest2Variant1ExplanationRequestVariant2\ExplanationVariant2Enum::class];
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
