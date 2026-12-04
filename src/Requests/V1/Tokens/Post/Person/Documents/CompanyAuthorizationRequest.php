<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Tokens\Post\Person\Documents;

/**
 * documents_param
 */
final class CompanyAuthorizationRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Tokens\Post\Person\Documents\CompanyAuthorization\AuthorizationFilesCollection $files;
}
