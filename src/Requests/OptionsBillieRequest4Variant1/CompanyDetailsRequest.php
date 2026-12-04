<?php

declare(strict_types=1);

namespace StripeSDK\Requests\OptionsBillieRequest4Variant1;

final class CompanyDetailsRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\CompanyDetailsRequest4Variant1\Request4Variant1Request::class, \StripeSDK\Enums\CompanyDetailsRequest4Variant2\Request4Variant2Enum::class];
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
