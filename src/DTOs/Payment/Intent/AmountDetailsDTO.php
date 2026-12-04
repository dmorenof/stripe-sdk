<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment\Intent;

final class AmountDetailsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Payment\FlowsAmountDetails::class, \StripeSDK\DTOs\Payment\FlowsAmountDetailsClient::class];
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
