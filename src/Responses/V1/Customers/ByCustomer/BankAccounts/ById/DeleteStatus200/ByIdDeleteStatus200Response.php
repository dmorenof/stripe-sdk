<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Customers\ByCustomer\BankAccounts\ById\DeleteStatus200;

final class ByIdDeleteStatus200Response extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Payment\AnyOfSource::class, \StripeSDK\DTOs\Deleted\AnyOfPaymentSource::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
    ];
}
