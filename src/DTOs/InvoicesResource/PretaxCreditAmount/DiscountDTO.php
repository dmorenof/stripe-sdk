<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\InvoicesResource\PretaxCreditAmount;

final class DiscountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Discount::class, \StripeSDK\DTOs\Deleted\Discount::class];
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
                'id',
                'object',
                'source',
                'start',
            ],
            'enum' => [
                'object' => [
                    'discount',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'id',
                'object',
                'source',
                'start',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'object' => [
                    'discount',
                ],
            ],
        ],
    ];
}
