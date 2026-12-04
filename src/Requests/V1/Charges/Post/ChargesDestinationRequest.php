<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Charges\Post;

final class ChargesDestinationRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\DestinationVariant1Request::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'account',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
    ];
}
