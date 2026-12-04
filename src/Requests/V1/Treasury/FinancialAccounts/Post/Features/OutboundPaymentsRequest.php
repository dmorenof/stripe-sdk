<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Treasury\FinancialAccounts\Post\Features;

/**
 * outbound_payments
 */
final class OutboundPaymentsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Treasury\FinancialAccounts\Post\Features\OutboundPayments\PaymentsAchRequest $ach;
    public \StripeSDK\Requests\V1\Treasury\FinancialAccounts\Post\Features\OutboundPayments\DomesticWireRequest $us_domestic_wire;
}
