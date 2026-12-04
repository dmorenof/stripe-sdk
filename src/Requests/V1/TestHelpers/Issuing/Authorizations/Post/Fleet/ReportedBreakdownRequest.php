<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\Post\Fleet;

/**
 * fleet_reported_breakdown_specs
 */
final class ReportedBreakdownRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\BreakdownFuelRequest $fuel;
    public \StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\NonFuelRequest $non_fuel;
    public \StripeSDK\Requests\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\BreakdownTaxRequest $tax;
}
