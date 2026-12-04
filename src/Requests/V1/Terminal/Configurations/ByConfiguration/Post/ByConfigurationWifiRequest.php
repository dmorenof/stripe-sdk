<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Terminal\Configurations\ByConfiguration\Post;

final class ByConfigurationWifiRequest extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Requests\ByConfigurationWifiRequestVariant1\WifiVariant1Request::class, \StripeSDK\Enums\ByConfigurationWifiRequestVariant2\WifiVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'enterprise_eap_peap',
                    'enterprise_eap_tls',
                    'personal_psk',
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
