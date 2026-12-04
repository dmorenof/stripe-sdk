<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

final class OptionsPaypalRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\OptionsPaypalRequest3Variant1\Request3Variant1Request::class, \StripeSDK\Enums\OptionsPaypalRequest3Variant2\Request3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    '',
                    'manual',
                ],
                'preferred_locale' => [
                    'cs-CZ',
                    'da-DK',
                    'de-AT',
                    'de-DE',
                    'de-LU',
                    'el-GR',
                    'en-GB',
                    'en-US',
                    'es-ES',
                    'fi-FI',
                    'fr-BE',
                    'fr-FR',
                    'fr-LU',
                    'hu-HU',
                    'it-IT',
                    'nl-BE',
                    'nl-NL',
                    'pl-PL',
                    'pt-PT',
                    'sk-SK',
                    'sv-SE',
                ],
                'setup_future_usage' => [
                    '',
                    'none',
                    'off_session',
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
