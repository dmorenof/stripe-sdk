<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Persons\Post\Documents;

/**
 * documents_param
 */
final class CompanyAuthorizationRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\Post\Documents\CompanyAuthorization\AuthorizationFilesCollection $files;
}
