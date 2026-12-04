<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions;

final class BankAccountRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\Request11Variant1Request::class, \StripeSDK\Enums\BankAccountRequest11Variant2\Request11Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'verification_method' => [
                    'automatic',
                    'instant',
                    'microdeposits',
                ],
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
