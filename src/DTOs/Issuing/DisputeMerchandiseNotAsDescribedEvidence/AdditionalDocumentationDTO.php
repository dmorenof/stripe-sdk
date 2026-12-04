<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\DisputeMerchandiseNotAsDescribedEvidence;

final class AdditionalDocumentationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\File::class, 'null'];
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
                'object',
                'purpose',
                'size',
            ],
            'enum' => [
                'object' => [
                    'file',
                ],
                'purpose' => [
                    'account_requirement',
                    'additional_verification',
                    'business_icon',
                    'business_logo',
                    'customer_signature',
                    'dispute_evidence',
                    'document_provider_identity_document',
                    'finance_report_run',
                    'financial_account_statement',
                    'identity_document',
                    'identity_document_downloadable',
                    'issuing_regulatory_reporting',
                    'pci_document',
                    'platform_terms_of_service',
                    'selfie',
                    'sigma_scheduled_query',
                    'tax_document_user_upload',
                    'terminal_android_apk',
                    'terminal_reader_splashscreen',
                    'terminal_wifi_certificate',
                    'terminal_wifi_private_key',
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
