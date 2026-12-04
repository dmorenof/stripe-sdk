<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\PersonalizationDesigns\Get\Query;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class LookupKeysCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'maxLength' => 200,
    ];
}
