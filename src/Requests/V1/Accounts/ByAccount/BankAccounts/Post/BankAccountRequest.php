<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\BankAccounts\Post;

final class BankAccountRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\BankAccountRequest2Variant1\Request2Variant1Request::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'account_number',
                'country',
            ],
            'enum' => [
                'account_holder_type' => [
                    'company',
                    'individual',
                ],
                'account_type' => [
                    'checking',
                    'futsu',
                    'savings',
                    'toza',
                ],
                'object' => [
                    'bank_account',
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
    ];
}
