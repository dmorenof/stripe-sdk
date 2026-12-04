<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post;

/**
 * person_documents_specs
 *
 * Documents that may be submitted to satisfy various informational requests.
 */
final class ByPersonDocumentsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\CompanyAuthorizationRequest $company_authorization;
    public \StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\DocumentsPassportRequest $passport;
    public \StripeSDK\Requests\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\DocumentsVisaRequest $visa;
}
