<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing\Transaction;

final class DisputeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Issuing\Dispute::class, 'null'];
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
                'amount',
                'created',
                'currency',
                'evidence',
                'id',
                'livemode',
                'metadata',
                'object',
                'status',
                'transaction',
            ],
            'enum' => [
                'loss_reason' => [
                    'cardholder_authentication_issuer_liability',
                    'eci5_token_transaction_with_tavv',
                    'excess_disputes_in_timeframe',
                    'has_not_met_the_minimum_dispute_amount_requirements',
                    'invalid_duplicate_dispute',
                    'invalid_incorrect_amount_dispute',
                    'invalid_no_authorization',
                    'invalid_use_of_disputes',
                    'merchandise_delivered_or_shipped',
                    'merchandise_or_service_as_described',
                    'not_cancelled',
                    'other',
                    'refund_issued',
                    'submitted_beyond_allowable_time_limit',
                    'transaction_3ds_required',
                    'transaction_approved_after_prior_fraud_dispute',
                    'transaction_authorized',
                    'transaction_electronically_read',
                    'transaction_qualifies_for_visa_easy_payment_service',
                    'transaction_unattended',
                ],
                'object' => [
                    'issuing.dispute',
                ],
                'status' => [
                    'expired',
                    'lost',
                    'submitted',
                    'unsubmitted',
                    'won',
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
