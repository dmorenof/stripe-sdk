<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\RefundDestinationDetails;

/**
 * refund_destination_details_crypto
 */
final class Crypto extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The transaction hash of the refund.
     */
    public ?string $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reference' => $value === null || is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
