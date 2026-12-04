<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * FeedbackOptionsStatusTransitions
 */
final class FeedbackOptionsStatusTransitions extends \SDKGenerator\Runtime\DTO
{
    /**
     * The time the feedback option was deactivated, if any. Measured in seconds since Unix epoch.
     * Format: unix-time
     */
    public ?int $deactivated_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deactivated_at' => $value === null || is_int($value) ? $this->deactivated_at = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
