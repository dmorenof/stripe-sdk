<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ExchangeRate;

/** @extends \SDKGenerator\Runtime\Map<float> */
final class RatesMap extends \SDKGenerator\Runtime\Map
{
    protected const string VALUE_TYPE = 'float';
    protected const bool VALUE_NULLABLE = false;
}
