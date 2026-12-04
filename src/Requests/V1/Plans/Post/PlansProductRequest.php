<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Plans\Post;

final class PlansProductRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ProductVariant1Request::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'name',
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
