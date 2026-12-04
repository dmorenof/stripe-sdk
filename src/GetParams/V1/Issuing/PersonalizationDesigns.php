<?php

declare(strict_types=1);

namespace StripeSDK\GetParams\V1\Issuing;

final class PersonalizationDesigns extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'lookup_keys' => 'lookup_keys',
            'preferences' => 'preferences',
            'starting_after' => 'starting_after',
            'status' => 'status',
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

    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?\StripeSDK\Collections\V1\Issuing\PersonalizationDesigns\Get\Query\LookupKeysCollection $lookup_keys;
    public ?\StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Query\QueryPreferencesDTO $preferences;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Issuing\PersonalizationDesigns\Get\Query\QueryStatusEnum $status;
    public ?\StripeSDK\Requests\V1\Issuing\PersonalizationDesigns\Get $body;
}
