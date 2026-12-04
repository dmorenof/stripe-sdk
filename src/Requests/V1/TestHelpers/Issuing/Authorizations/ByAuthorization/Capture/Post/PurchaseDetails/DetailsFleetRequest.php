<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails;

/**
 * fleet_specs
 */
final class DetailsFleetRequest extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'purchase_type' => [
            'maxLength' => 5000,
        ],
        'service_type' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\PromptDataRequest $cardholder_prompt_data;
    public \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\PurchaseTypeEnum $purchase_type {
        set {
            $this->assigning('purchase_type', $value);
            $this->purchase_type = $value;
        }
    }
    public \StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ReportedBreakdownRequest $reported_breakdown;
    public \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ServiceTypeEnum $service_type {
        set {
            $this->assigning('service_type', $value);
            $this->service_type = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'purchase_type' => is_string($value) ? $this->purchase_type = \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\PurchaseTypeEnum::from($value) : parent::assignMember($name, $value),
            'service_type' => is_string($value) ? $this->service_type = \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ServiceTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
