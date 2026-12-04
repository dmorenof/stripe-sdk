<?php

declare(strict_types=1);

namespace StripeSDK\Collections\BankAccountRequestVariant1\Documents\BankAccountOwnershipVerification;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class VerificationFilesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'maxLength' => 500,
    ];
}
