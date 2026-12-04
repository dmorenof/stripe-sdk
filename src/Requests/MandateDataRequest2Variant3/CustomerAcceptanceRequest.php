<?php

declare(strict_types=1);

namespace StripeSDK\Requests\MandateDataRequest2Variant3;

/**
 * customer_acceptance_param
 */
final class CustomerAcceptanceRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'online',
        'type',
    ];

    protected const array VALIDATION = [
        'type' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Requests\MandateDataRequest2Variant3\CustomerAcceptance\AcceptanceOnlineRequest $online;
    public \StripeSDK\Enums\MandateDataRequest2Variant3\CustomerAcceptance\AcceptanceTypeEnum $type {
        set {
            $this->assigning('type', $value);
            $this->type = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\MandateDataRequest2Variant3\CustomerAcceptance\AcceptanceTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
