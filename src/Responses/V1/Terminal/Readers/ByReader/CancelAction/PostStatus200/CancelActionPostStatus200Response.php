<?php

declare(strict_types=1);

namespace StripeSDK\Responses\V1\Terminal\Readers\ByReader\CancelAction\PostStatus200;

final class CancelActionPostStatus200Response extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\Terminal\Reader::class, \StripeSDK\DTOs\DeletedTerminal\Reader::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'device_type',
                'id',
                'label',
                'livemode',
                'metadata',
                'object',
                'serial_number',
            ],
            'enum' => [
                'device_type' => [
                    'bbpos_chipper2x',
                    'bbpos_wisepad3',
                    'bbpos_wisepos_e',
                    'mobile_phone_reader',
                    'simulated_stripe_s700',
                    'simulated_stripe_s710',
                    'simulated_verifone_m425',
                    'simulated_verifone_p630',
                    'simulated_verifone_ux700',
                    'simulated_verifone_v660p',
                    'simulated_wisepos_e',
                    'stripe_m2',
                    'stripe_s700',
                    'stripe_s710',
                    'verifone_P400',
                    'verifone_m425',
                    'verifone_p630',
                    'verifone_ux700',
                    'verifone_v660p',
                ],
                'object' => [
                    'terminal.reader',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'deleted',
                'device_type',
                'id',
                'object',
                'serial_number',
            ],
            'enum' => [
                'deleted' => [
                    true,
                ],
                'device_type' => [
                    'bbpos_chipper2x',
                    'bbpos_wisepad3',
                    'bbpos_wisepos_e',
                    'mobile_phone_reader',
                    'simulated_stripe_s700',
                    'simulated_stripe_s710',
                    'simulated_verifone_m425',
                    'simulated_verifone_p630',
                    'simulated_verifone_ux700',
                    'simulated_verifone_v660p',
                    'simulated_wisepos_e',
                    'stripe_m2',
                    'stripe_s700',
                    'stripe_s710',
                    'verifone_P400',
                    'verifone_m425',
                    'verifone_p630',
                    'verifone_ux700',
                    'verifone_v660p',
                ],
                'object' => [
                    'terminal.reader',
                ],
            ],
        ],
    ];
}
