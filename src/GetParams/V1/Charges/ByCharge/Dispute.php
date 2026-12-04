<?php

declare(strict_types=1);

namespace StripeSDK\GetParams\V1\Charges\ByCharge;

final class Dispute extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'expand' => 'expand',
        ],
        'header' => [],
    ];

    public const bool OPERATION_BODY = true;

    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?\StripeSDK\Requests\V1\Charges\ByCharge\Dispute\Get $body;
}
