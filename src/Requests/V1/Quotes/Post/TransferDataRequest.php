<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Quotes\Post;

final class TransferDataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\TransferDataRequest4Variant1\Request4Variant1Request::class, \StripeSDK\Enums\TransferDataRequest4Variant2\Request4Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'destination',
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
