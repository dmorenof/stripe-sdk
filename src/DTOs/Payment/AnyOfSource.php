<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

final class AnyOfSource extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Account::class, \StripeSDK\DTOs\BankAccount::class, \StripeSDK\DTOs\Card::class, \StripeSDK\DTOs\Source::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'account',
                ],
                'type' => [
                    'custom',
                    'express',
                    'none',
                    'standard',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'country',
                'currency',
                'id',
                'last4',
                'object',
                'status',
            ],
            'enum' => [
                'object' => [
                    'bank_account',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'brand',
                'exp_month',
                'exp_year',
                'funding',
                'id',
                'last4',
                'object',
            ],
            'enum' => [
                'object' => [
                    'card',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'client_secret',
                'created',
                'flow',
                'id',
                'livemode',
                'object',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'source',
                ],
                'type' => [
                    'ach_credit_transfer',
                    'ach_debit',
                    'acss_debit',
                    'alipay',
                    'au_becs_debit',
                    'bancontact',
                    'card',
                    'card_present',
                    'eps',
                    'giropay',
                    'ideal',
                    'klarna',
                    'multibanco',
                    'p24',
                    'sepa_debit',
                    'sofort',
                    'three_d_secure',
                    'wechat',
                ],
            ],
        ],
    ];
}
