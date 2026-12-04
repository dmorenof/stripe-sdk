<?php

declare(strict_types=1);

namespace StripeSDK\Requests\EnhancedEvidenceRequest2Variant1;

/**
 * visa_compelling_evidence3
 */
final class Evidence3Request extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\EnhancedEvidenceRequest2Variant1\VisaCompellingEvidence3\DisputedTransactionRequest $disputed_transaction;
    public \StripeSDK\Collections\EnhancedEvidenceRequest2Variant1\VisaCompellingEvidence3\UndisputedTransactionsCollection $prior_undisputed_transactions;
}
