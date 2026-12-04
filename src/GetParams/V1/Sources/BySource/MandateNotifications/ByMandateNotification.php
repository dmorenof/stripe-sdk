<?php

declare(strict_types=1);

namespace StripeSDK\GetParams\V1\Sources\BySource\MandateNotifications;

final class ByMandateNotification extends \SDKGenerator\Runtime\DTO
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
    public ?\StripeSDK\Requests\V1\Sources\BySource\MandateNotifications\ByMandateNotification\Get $body;
}
