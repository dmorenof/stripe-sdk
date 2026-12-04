<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\Subscriptions;

final class Post extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
        'default_payment_method' => [
            'maxLength' => 5000,
        ],
        'default_source' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 500,
        ],
    ];

    /**
     * A list of prices and quantities that will generate invoice items appended to the next invoice for this subscription. You may pass up to 20 items.
     */
    public \StripeSDK\Collections\V1\Subscriptions\Post\InvoiceItemsCollection $add_invoice_items;
    /**
     * A non-negative decimal between 0 and 100, with at most two decimal places. This represents the percentage of the subscription invoice total that will be transferred to the application owner's Stripe account. The request must be made by a platform account on a connected account in order to set an application fee percentage. For more information, see the application fees [documentation](https://stripe.com/docs/connect/subscriptions#collecting-fees-on-subscriptions).
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\FeePercentRequest $application_fee_percent;
    /**
     * Automatic tax settings for this subscription.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\AutomaticTaxRequest $automatic_tax;
    /**
     * A past timestamp to backdate the subscription's start date to. If set, the first invoice will contain line items for the timespan between the start date and the current time. Can be combined with trials and the billing cycle anchor.
     * Format: unix-time
     */
    public int $backdate_start_date;
    /**
     * A future timestamp in UTC format to anchor the subscription's [billing cycle](https://docs.stripe.com/subscriptions/billing-cycle). The anchor is the reference point that aligns future billing cycle dates. It sets the day of week for `week` intervals, the day of month for `month` and `year` intervals, and the month of year for `year` intervals.
     * Format: unix-time
     */
    public int $billing_cycle_anchor;
    /**
     * Mutually exclusive with billing_cycle_anchor and only valid with monthly and yearly price intervals. When provided, the billing_cycle_anchor is set to the next occurrence of the day_of_month at the hour, minute, and second UTC.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\AnchorConfigRequest $billing_cycle_anchor_config;
    /**
     * Controls how prorations and invoices for subscriptions are calculated and orchestrated.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\BillingModeRequest $billing_mode;
    /**
     * An array of billing schedules, which allow you to bill customers in advance for multiple service periods. Requires flexible billing mode and API version 2026-05-27.dahlia or later. Learn more about [prebilling](https://docs.stripe.com/billing/subscriptions/prebilling).
     */
    public \StripeSDK\Collections\V1\Subscriptions\Post\BillingSchedulesCollection $billing_schedules;
    /**
     * Define thresholds at which an invoice will be sent, and the subscription advanced to a new billing period. When updating, pass an empty string to remove previously-defined thresholds.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\BillingThresholdsRequest $billing_thresholds;
    /**
     * A timestamp at which the subscription should cancel. If set to a date before the current period ends, this will cause a proration if prorations have been enabled using `proration_behavior`. If set during a future period, this will always cause a proration for that period.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\CancelAtRequest $cancel_at;
    /**
     * Indicate whether this subscription should cancel at the end of the current period (`current_period_end`). Defaults to `false`.
     */
    public bool $cancel_at_period_end;
    /**
     * Either `charge_automatically`, or `send_invoice`. When charging automatically, Stripe will attempt to pay this subscription at the end of the cycle using the default source attached to the customer. When sending an invoice, Stripe will email your customer an invoice with payment instructions and mark the subscription as `active`. Defaults to `charge_automatically`.
     */
    public \StripeSDK\Enums\V1\Subscriptions\Post\CollectionMethodEnum $collection_method;
    /**
     * Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * The identifier of the customer to subscribe.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * The identifier of the account representing the customer to subscribe.
     */
    public string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    /**
     * Number of days a customer has to pay invoices generated by this subscription. Valid only for subscriptions where `collection_method` is set to `send_invoice`.
     */
    public int $days_until_due;
    /**
     * ID of the default payment method for the subscription. It must belong to the customer associated with the subscription. This takes precedence over `default_source`. If neither are set, invoices will use the customer's [invoice_settings.default_payment_method](https://docs.stripe.com/api/customers/object#customer_object-invoice_settings-default_payment_method) or [default_source](https://docs.stripe.com/api/customers/object#customer_object-default_source).
     */
    public string $default_payment_method {
        set {
            $this->assigning('default_payment_method', $value);
            $this->default_payment_method = $value;
        }
    }
    /**
     * ID of the default payment source for the subscription. It must belong to the customer associated with the subscription and be in a chargeable state. If `default_payment_method` is also set, `default_payment_method` will take precedence. If neither are set, invoices will use the customer's [invoice_settings.default_payment_method](https://docs.stripe.com/api/customers/object#customer_object-invoice_settings-default_payment_method) or [default_source](https://docs.stripe.com/api/customers/object#customer_object-default_source).
     */
    public string $default_source {
        set {
            $this->assigning('default_source', $value);
            $this->default_source = $value;
        }
    }
    /**
     * The tax rates that will apply to any subscription item that does not have `tax_rates` set. Invoices created will have their `default_tax_rates` populated from the subscription.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\TaxRatesRequest $default_tax_rates;
    /**
     * The subscription's description, meant to be displayable to the customer. Use this field to optionally store an explanation of the subscription for rendering in Stripe surfaces and certain local payment methods UIs.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * The coupons to redeem into discounts for the subscription. If not specified or empty, inherits the discount from the subscription's customer.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\SubscriptionsDiscountsRequest $discounts;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * All invoices will be billed using the specified settings.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\InvoiceSettingsRequest $invoice_settings;
    /**
     * A list of up to 20 subscription items, each with an attached price.
     */
    public \StripeSDK\Collections\V1\Subscriptions\Post\SubscriptionsItemsCollection $items;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\SubscriptionsMetadataRequest $metadata;
    /**
     * Indicates if a customer is on or off-session while an invoice payment is attempted. Defaults to `false` (on-session).
     */
    public bool $off_session;
    /**
     * The account on behalf of which to charge, for each of the subscription's invoices.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\OnBehalfRequest $on_behalf_of;
    /**
     * Controls how Stripe handles the first invoice when payment is required and `collection_method=charge_automatically`. Subscriptions with `collection_method=send_invoice` are automatically activated regardless of the first Invoice status.
     */
    public \StripeSDK\Enums\V1\Subscriptions\Post\PaymentBehaviorEnum $payment_behavior;
    /**
     * Payment settings to pass to invoices created by the subscription.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\PaymentSettingsRequest $payment_settings;
    /**
     * Specifies an interval for how often to bill for any pending invoice items. It is analogous to calling [Create an invoice](/api/invoices/create) for the given subscription at the specified interval.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\InvoiceIntervalRequest $pending_invoice_item_interval;
    /**
     * Determines how to handle [prorations](https://docs.stripe.com/billing/subscriptions/prorations) resulting from the `billing_cycle_anchor`. If no value is passed, the default is `create_prorations`.
     */
    public \StripeSDK\Enums\V1\Subscriptions\Post\ProrationBehaviorEnum $proration_behavior;
    /**
     * If specified, the funds from the subscription's invoices will be transferred to the destination and the ID of the resulting transfers will be found on the resulting charges.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\TransferDataRequest $transfer_data;
    /**
     * Unix timestamp representing the end of the trial period the customer will get before being charged for the first time. If set, trial_end will override the default trial period of the plan the customer is being subscribed to. The special value `now` can be provided to end the customer's trial immediately. Can be at most two years from `billing_cycle_anchor`. See [Using trial periods on subscriptions](https://docs.stripe.com/billing/subscriptions/trials/free-trials) to learn more.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\TrialEndRequest $trial_end;
    /**
     * Indicates if a plan's `trial_period_days` should be applied to the subscription. Setting `trial_end` per subscription is preferred, and this defaults to `false`. Setting this flag to `true` together with `trial_end` is not allowed. See [Using trial periods on subscriptions](https://docs.stripe.com/billing/subscriptions/trials/free-trials) to learn more.
     */
    public bool $trial_from_plan;
    /**
     * Integer representing the number of trial period days before the customer is charged for the first time. This will always overwrite any trials that might apply via a subscribed plan. See [Using trial periods on subscriptions](https://docs.stripe.com/billing/subscriptions/trials/free-trials) to learn more.
     */
    public int $trial_period_days;
    /**
     * Settings related to subscription trials.
     */
    public \StripeSDK\Requests\V1\Subscriptions\Post\TrialSettingsRequest $trial_settings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'backdate_start_date' => is_int($value) ? $this->backdate_start_date = $value : parent::assignMember($name, $value),
            'billing_cycle_anchor' => is_int($value) ? $this->billing_cycle_anchor = $value : parent::assignMember($name, $value),
            'cancel_at_period_end' => is_bool($value) ? $this->cancel_at_period_end = $value : parent::assignMember($name, $value),
            'collection_method' => is_string($value) ? $this->collection_method = \StripeSDK\Enums\V1\Subscriptions\Post\CollectionMethodEnum::from($value) : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'customer' => is_string($value) ? $this->customer = $value : parent::assignMember($name, $value),
            'customer_account' => is_string($value) ? $this->customer_account = $value : parent::assignMember($name, $value),
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            'default_payment_method' => is_string($value) ? $this->default_payment_method = $value : parent::assignMember($name, $value),
            'default_source' => is_string($value) ? $this->default_source = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'off_session' => is_bool($value) ? $this->off_session = $value : parent::assignMember($name, $value),
            'payment_behavior' => is_string($value) ? $this->payment_behavior = \StripeSDK\Enums\V1\Subscriptions\Post\PaymentBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\V1\Subscriptions\Post\ProrationBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'trial_from_plan' => is_bool($value) ? $this->trial_from_plan = $value : parent::assignMember($name, $value),
            'trial_period_days' => is_int($value) ? $this->trial_period_days = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
