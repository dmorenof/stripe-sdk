<?php

declare(strict_types=1);

namespace StripeSDK;

final class Configuration extends \SDKGenerator\Runtime\Configuration
{
    public string $baseUrl = 'https://api.stripe.com';
}
