<?php

declare(strict_types=1);

namespace StripeSDK\Requests;

/**
 * invoice_payment_method_options_param
 */
final class Request18Variant1Request extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\BankAccountRequest18Variant1\FinancialConnectionsRequest $financial_connections;
    public \StripeSDK\Enums\BankAccountRequest18Variant1\VerificationMethodEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\BankAccountRequest18Variant1\VerificationMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
