<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Customers\ByCustomer\Sources\Post;

final class SourcesCardRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\SourcesCardRequestVariant1\CardVariant1Request::class, 'string'];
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
