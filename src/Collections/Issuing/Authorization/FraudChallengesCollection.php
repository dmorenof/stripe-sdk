<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Issuing\Authorization;

/** @extends \SDKGenerator\Runtime\TypedArray<\StripeSDK\DTOs\Issuing\AuthorizationFraudChallenge> */
final class FraudChallengesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Issuing\AuthorizationFraudChallenge::class;
}
