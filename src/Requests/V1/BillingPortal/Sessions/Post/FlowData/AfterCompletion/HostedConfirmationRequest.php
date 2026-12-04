<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\BillingPortal\Sessions\Post\FlowData\AfterCompletion;

/**
 * after_completion_hosted_confirmation_param
 */
final class HostedConfirmationRequest extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'custom_message' => [
            'maxLength' => 500,
        ],
    ];

    public string $custom_message {
        set {
            $this->assigning('custom_message', $value);
            $this->custom_message = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom_message' => is_string($value) ? $this->custom_message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
