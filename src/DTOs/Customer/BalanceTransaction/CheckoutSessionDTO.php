<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Customer\BalanceTransaction;

final class CheckoutSessionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\DTOs\Checkout\Session::class, 'null'];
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
                'automatic_tax',
                'created',
                'custom_fields',
                'custom_text',
                'expires_at',
                'id',
                'livemode',
                'mode',
                'object',
                'payment_method_types',
                'payment_status',
                'shipping_options',
            ],
            'enum' => [
                'mode' => [
                    'payment',
                    'setup',
                    'subscription',
                ],
                'object' => [
                    'checkout.session',
                ],
                'payment_status' => [
                    'no_payment_required',
                    'paid',
                    'unpaid',
                ],
                'redirect_on_completion' => [
                    'always',
                    'if_required',
                    'never',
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
