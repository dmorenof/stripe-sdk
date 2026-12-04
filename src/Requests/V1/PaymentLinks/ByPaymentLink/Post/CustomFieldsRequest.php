<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentLinks\ByPaymentLink\Post;

final class CustomFieldsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Request9Variant1Collection::class, \StripeSDK\Enums\CustomFieldsRequest9Variant2\Request9Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'key',
                    'label',
                    'type',
                ],
                'enum' => [
                    'type' => [
                        'dropdown',
                        'numeric',
                        'text',
                    ],
                ],
                'deep' => [
                    'label' => [
                        'json' => [
                            'object',
                        ],
                        'required' => [
                            'custom',
                            'type',
                        ],
                        'enum' => [
                            'type' => [
                                'custom',
                            ],
                        ],
                    ],
                ],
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
