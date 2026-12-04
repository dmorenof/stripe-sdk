<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Tokens\Post\Person\AdditionalTosAcceptances\Account;

final class UserAgentRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\UserAgentRequest11Variant2\Request11Variant2Enum::class];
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
