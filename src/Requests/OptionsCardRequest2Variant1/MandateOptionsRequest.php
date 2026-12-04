<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsCardRequest2Variant1;

/**
 * mandate_options_param
 */
final class MandateOptionsRequest extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 200,
        ],
    ];

    public int $amount;
    public \StripeSDK\Enums\OptionsCardRequest2Variant1\MandateOptions\AmountTypeEnum $amount_type;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'amount_type' => is_string($value) ? $this->amount_type = \StripeSDK\Enums\OptionsCardRequest2Variant1\MandateOptions\AmountTypeEnum::from($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
