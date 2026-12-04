<?php

declare(strict_types=1);

namespace StripeSDK\Requests\TransferDataRequest3Variant1;

final class TransferDataRequest3Variant1AmountRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\TransferDataRequest3Variant1AmountRequestVariant2\AmountVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
