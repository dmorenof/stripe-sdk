<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\Post\Company;

final class RegistrationDateRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DateVariant1Request::class, \StripeSDK\Enums\DateVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'day',
                'month',
                'year',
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
