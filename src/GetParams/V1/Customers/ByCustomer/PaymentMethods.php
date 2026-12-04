<?php

declare(strict_types=1);

namespace StripeSDK\GetParams\V1\Customers\ByCustomer;

final class PaymentMethods extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'allow_redisplay' => 'allow_redisplay',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'starting_after' => 'starting_after',
            'type' => 'type',
        ],
        'header' => [],
    ];

    public const bool OPERATION_BODY = true;

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\Enums\V1\Customers\ByCustomer\PaymentMethods\Get\Query\AllowRedisplayEnum $allow_redisplay;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Customers\ByCustomer\PaymentMethods\Get\Query\QueryTypeEnum $type;
    public ?\StripeSDK\Requests\V1\Customers\ByCustomer\PaymentMethods\Get $body;
}
