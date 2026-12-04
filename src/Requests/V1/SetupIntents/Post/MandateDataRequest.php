<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\SetupIntents\Post;

final class MandateDataRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\MandateDataRequest3Variant1\Request3Variant1Request::class, \StripeSDK\Enums\MandateDataRequest3Variant2\Request3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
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
