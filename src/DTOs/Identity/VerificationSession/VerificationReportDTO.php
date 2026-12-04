<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Identity\VerificationSession;

final class VerificationReportDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Identity\VerificationReport::class, 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'created',
                'id',
                'livemode',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'identity.verification_report',
                ],
                'type' => [
                    'document',
                    'id_number',
                    'verification_flow',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
