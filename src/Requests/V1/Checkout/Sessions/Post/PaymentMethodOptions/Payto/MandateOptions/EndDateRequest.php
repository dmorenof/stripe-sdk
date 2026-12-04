<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Checkout\Sessions\Post\PaymentMethodOptions\Payto\MandateOptions;

final class EndDateRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EndDateRequestVariant2\DateVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
