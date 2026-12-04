<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout\Session;

final class PaymentLinkDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Payment\Link::class, 'null'];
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
                'active',
                'after_completion',
                'allow_promotion_codes',
                'automatic_tax',
                'billing_address_collection',
                'currency',
                'custom_fields',
                'custom_text',
                'customer_creation',
                'id',
                'livemode',
                'metadata',
                'object',
                'payment_method_collection',
                'phone_number_collection',
                'shipping_options',
                'submit_type',
                'tax_id_collection',
                'url',
            ],
            'enum' => [
                'billing_address_collection' => [
                    'auto',
                    'required',
                ],
                'customer_creation' => [
                    'always',
                    'if_required',
                ],
                'object' => [
                    'payment_link',
                ],
                'payment_method_collection' => [
                    'always',
                    'if_required',
                ],
                'submit_type' => [
                    'auto',
                    'book',
                    'donate',
                    'pay',
                    'subscribe',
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
