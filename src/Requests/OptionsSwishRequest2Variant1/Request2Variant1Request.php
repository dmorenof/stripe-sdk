<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsSwishRequest2Variant1;

/**
 * payment_intent_payment_method_options_param
 */
final class Request2Variant1Request extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\OptionsSwishRequest2Variant1\OptionsSwishRequest2Variant1ReferenceRequest $reference;
    public \StripeSDK\Enums\OptionsSwishRequest2Variant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsSwishRequest2Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
