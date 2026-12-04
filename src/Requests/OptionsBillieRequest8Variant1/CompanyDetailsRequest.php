<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsBillieRequest8Variant1;

final class CompanyDetailsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CompanyDetailsRequest8Variant1\Request8Variant1Request::class, \StripeSDK\Enums\CompanyDetailsRequest8Variant2\Request8Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'registration_type' => [
                    '',
                    'ch_ein',
                    'de_hrb',
                    'dk_cvr',
                    'es_cif',
                    'fi_tunnus',
                    'fr_siren',
                    'fr_siret',
                    'it_rea',
                    'nl_kvk',
                    'no_org_number',
                    'no_pno',
                    'se_org_number',
                    'se_pno',
                    'uk_crn',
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
