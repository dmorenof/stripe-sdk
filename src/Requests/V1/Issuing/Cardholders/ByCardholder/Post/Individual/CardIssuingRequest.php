<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Cardholders\ByCardholder\Post\Individual;

/**
 * card_issuing_param
 */
final class CardIssuingRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Issuing\Cardholders\ByCardholder\Post\Individual\CardIssuing\TermsAcceptanceRequest $user_terms_acceptance;
}
