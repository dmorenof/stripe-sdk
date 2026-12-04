<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Identity\VerificationSessions\Post;

/**
 * session_options_param
 *
 * A set of options for the session’s verification checks.
 */
final class VerificationSessionsOptionsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\V1\Identity\VerificationSessions\Post\Options\OptionsDocumentRequest $document;
}
