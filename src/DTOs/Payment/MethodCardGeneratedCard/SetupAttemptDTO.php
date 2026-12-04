<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\MethodCardGeneratedCard;

final class SetupAttemptDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Setup\Attempt::class, 'null'];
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
                'object',
            ],
            'required' => [
                'created',
                'id',
                'livemode',
                'object',
                'payment_method',
                'payment_method_details',
                'setup_intent',
                'status',
                'usage',
            ],
            'enum' => [
                'object' => [
                    'setup_attempt',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
