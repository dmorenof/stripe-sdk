<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Climate\Orders\ByOrder\Post;

final class ByOrderBeneficiaryRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\BeneficiaryVariant1Request::class, \StripeSDK\Enums\BeneficiaryVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'public_name',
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
