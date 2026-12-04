<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Charges\Post;

final class ChargesCardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CardVariant1Request::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'exp_month',
                'exp_year',
                'number',
            ],
            'enum' => [
                'object' => [
                    'card',
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
    ];
}
