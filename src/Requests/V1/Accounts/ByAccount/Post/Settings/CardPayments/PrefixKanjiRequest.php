<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Post\Settings\CardPayments;

final class PrefixKanjiRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\PrefixKanjiRequest2Variant2\Request2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 10,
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
