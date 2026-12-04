<?php

declare(strict_types=1);

namespace StripeSDK\Requests\LineItemsRequest3Variant1Item;

/**
 * amount_details_line_item_payment_method_options_param
 */
final class MethodOptionsRequest extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Requests\LineItemsRequest3Variant1Item\PaymentMethodOptions\OptionsCardRequest $card;
    public \StripeSDK\Requests\LineItemsRequest3Variant1Item\PaymentMethodOptions\CardPresentRequest $card_present;
    public \StripeSDK\Requests\LineItemsRequest3Variant1Item\PaymentMethodOptions\OptionsKlarnaRequest $klarna;
    public \StripeSDK\Requests\LineItemsRequest3Variant1Item\PaymentMethodOptions\OptionsPaypalRequest $paypal;
}
