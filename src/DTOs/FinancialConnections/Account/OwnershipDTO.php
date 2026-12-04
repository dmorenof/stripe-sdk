<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections\Account;

final class OwnershipDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\FinancialConnections\AccountOwnership::class, 'null'];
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
                'object',
                'owners',
            ],
            'enum' => [
                'object' => [
                    'financial_connections.account_ownership',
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
