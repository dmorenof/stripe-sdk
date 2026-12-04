<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Refund\AnyOfTransferReversal;

final class TransferReversalDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Transfer\Reversal::class, 'null'];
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
                'amount',
                'created',
                'currency',
                'id',
                'object',
                'transfer',
            ],
            'enum' => [
                'object' => [
                    'transfer_reversal',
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
