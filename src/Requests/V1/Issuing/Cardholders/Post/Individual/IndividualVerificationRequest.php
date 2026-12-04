<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Issuing\Cardholders\Post\Individual;

/**
 * person_verification_param
 */
final class IndividualVerificationRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Issuing\Cardholders\Post\Individual\Verification\VerificationDocumentRequest $document;
}
