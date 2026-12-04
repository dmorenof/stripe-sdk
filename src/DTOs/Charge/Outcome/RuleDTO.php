<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Charge\Outcome;

final class RuleDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Rule::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'id',
                'predicate',
            ],
        ],
    ];
}
