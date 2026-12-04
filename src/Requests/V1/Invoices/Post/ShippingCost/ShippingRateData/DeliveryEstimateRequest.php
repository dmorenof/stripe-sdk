<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Invoices\Post\ShippingCost\ShippingRateData;

/**
 * delivery_estimate
 */
final class DeliveryEstimateRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Invoices\Post\ShippingCost\ShippingRateData\DeliveryEstimate\EstimateMaximumRequest $maximum;
    public \StripeSDK\Requests\V1\Invoices\Post\ShippingCost\ShippingRateData\DeliveryEstimate\EstimateMinimumRequest $minimum;
}
