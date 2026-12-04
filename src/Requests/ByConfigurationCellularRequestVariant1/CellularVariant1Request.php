<?php

declare(strict_types=1);

namespace StripeSDK\Requests\ByConfigurationCellularRequestVariant1;

/**
 * cellular
 */
final class CellularVariant1Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
