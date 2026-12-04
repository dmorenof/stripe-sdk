<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\LegalEntity;

/**
 * LegalEntityRepresentativeDeclaration
 */
final class RepresentativeDeclaration extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'ip' => [
            'maxLength' => 5000,
        ],
        'user_agent' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The Unix timestamp marking when the representative declaration attestation was made.
     * Format: unix-time
     */
    public ?int $date;
    /**
     * The IP address from which the representative declaration attestation was made.
     */
    public ?string $ip {
        set {
            $this->assigning('ip', $value);
            $this->ip = $value;
        }
    }
    /**
     * The user-agent string from the browser where the representative declaration attestation was made.
     */
    public ?string $user_agent {
        set {
            $this->assigning('user_agent', $value);
            $this->user_agent = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'date' => $value === null || is_int($value) ? $this->date = $value : parent::assignMember($name, $value),
            'ip' => $value === null || is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'user_agent' => $value === null || is_string($value) ? $this->user_agent = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
