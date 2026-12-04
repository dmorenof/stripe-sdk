<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Balance\Transaction;

final class SourceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\ApplicationFee::class, \StripeSDK\DTOs\Charge::class, \StripeSDK\DTOs\ConnectCollectionTransfer::class, \StripeSDK\DTOs\Customer\CashBalanceTransaction::class, \StripeSDK\DTOs\Dispute::class, \StripeSDK\DTOs\FeeRefund::class, \StripeSDK\DTOs\Issuing\Authorization::class, \StripeSDK\DTOs\Issuing\Dispute::class, \StripeSDK\DTOs\Issuing\Transaction::class, \StripeSDK\DTOs\Payout::class, \StripeSDK\DTOs\Refund::class, \StripeSDK\DTOs\ReserveTransaction::class, \StripeSDK\DTOs\TaxDeductedAtSource::class, \StripeSDK\DTOs\Topup::class, \StripeSDK\DTOs\Transfer::class, \StripeSDK\DTOs\Transfer\Reversal::class, 'null'];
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
                'account',
                'amount',
                'amount_refunded',
                'application',
                'charge',
                'created',
                'currency',
                'id',
                'livemode',
                'object',
                'refunded',
                'refunds',
            ],
            'enum' => [
                'object' => [
                    'application_fee',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'amount_captured',
                'amount_refunded',
                'billing_details',
                'captured',
                'created',
                'currency',
                'disputed',
                'id',
                'livemode',
                'metadata',
                'object',
                'paid',
                'refunded',
                'status',
            ],
            'enum' => [
                'object' => [
                    'charge',
                ],
                'status' => [
                    'failed',
                    'pending',
                    'succeeded',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'currency',
                'destination',
                'id',
                'livemode',
                'object',
            ],
            'enum' => [
                'object' => [
                    'connect_collection_transfer',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'created',
                'currency',
                'customer',
                'ending_balance',
                'id',
                'livemode',
                'net_amount',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'customer_cash_balance_transaction',
                ],
                'type' => [
                    'adjusted_for_overdraft',
                    'applied_to_payment',
                    'funded',
                    'funding_reversed',
                    'refunded_from_payment',
                    'return_canceled',
                    'return_initiated',
                    'transferred_to_balance',
                    'unapplied_from_payment',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'balance_transactions',
                'charge',
                'created',
                'currency',
                'enhanced_eligibility_types',
                'evidence',
                'evidence_details',
                'id',
                'is_charge_refundable',
                'livemode',
                'metadata',
                'object',
                'reason',
                'status',
            ],
            'enum' => [
                'object' => [
                    'dispute',
                ],
                'status' => [
                    'lost',
                    'needs_response',
                    'prevented',
                    'under_review',
                    'warning_closed',
                    'warning_needs_response',
                    'warning_under_review',
                    'won',
                ],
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
                'fee',
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'fee_refund',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'approved',
                'authorization_method',
                'balance_transactions',
                'card',
                'created',
                'currency',
                'id',
                'livemode',
                'merchant_amount',
                'merchant_currency',
                'merchant_data',
                'metadata',
                'object',
                'request_history',
                'status',
                'transactions',
                'verification_data',
            ],
            'enum' => [
                'authorization_method' => [
                    'chip',
                    'contactless',
                    'keyed_in',
                    'online',
                    'swipe',
                ],
                'object' => [
                    'issuing.authorization',
                ],
                'status' => [
                    'closed',
                    'expired',
                    'pending',
                    'reversed',
                ],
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
                'object',
            ],
            'required' => [
                'amount',
                'card',
                'created',
                'currency',
                'id',
                'livemode',
                'merchant_amount',
                'merchant_currency',
                'merchant_data',
                'metadata',
                'object',
                'type',
            ],
            'enum' => [
                'object' => [
                    'issuing.transaction',
                ],
                'type' => [
                    'capture',
                    'refund',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'arrival_date',
                'automatic',
                'created',
                'currency',
                'id',
                'livemode',
                'method',
                'object',
                'reconciliation_status',
                'source_type',
                'status',
                'type',
            ],
            'enum' => [
                'object' => [
                    'payout',
                ],
                'reconciliation_status' => [
                    'completed',
                    'in_progress',
                    'not_applicable',
                ],
                'type' => [
                    'bank_account',
                    'card',
                ],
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
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'refund',
                ],
                'pending_reason' => [
                    'charge_pending',
                    'insufficient_funds',
                    'processing',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'currency',
                'id',
                'object',
            ],
            'enum' => [
                'object' => [
                    'reserve_transaction',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'object',
                'period_end',
                'period_start',
                'tax_deduction_account_number',
            ],
            'enum' => [
                'object' => [
                    'tax_deducted_at_source',
                ],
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
                'id',
                'livemode',
                'metadata',
                'object',
                'status',
            ],
            'enum' => [
                'object' => [
                    'topup',
                ],
                'status' => [
                    'canceled',
                    'failed',
                    'pending',
                    'reversed',
                    'succeeded',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'amount',
                'amount_reversed',
                'created',
                'currency',
                'id',
                'livemode',
                'metadata',
                'object',
                'reversals',
                'reversed',
            ],
            'enum' => [
                'object' => [
                    'transfer',
                ],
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
                'id',
                'object',
                'transfer',
            ],
            'enum' => [
                'object' => [
                    'transfer_reversal',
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
