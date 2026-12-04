<?php

declare(strict_types=1);

namespace StripeSDK\Requests\AcssDebitRequest9Variant1;

/**
 * invoice_payment_method_options_param
 */
final class Request9Variant1Request extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\AcssDebitRequest9Variant1\MandateOptionsRequest $mandate_options;
    public \StripeSDK\Enums\AcssDebitRequest9Variant1\VerificationMethodEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\AcssDebitRequest9Variant1\VerificationMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
