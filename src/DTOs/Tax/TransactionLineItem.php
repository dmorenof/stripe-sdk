<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

/**
 * Tax Transaction Line Item
 *
 * A Tax Transaction Line Item represents an individual item in a Tax Transaction.
 */
final class TransactionLineItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'amount_tax',
        'id',
        'livemode',
        'object_',
        'quantity',
        'reference',
        'tax_behavior',
        'tax_code',
        'type',
    ];

    protected const array PROPERTY_MAP = [
        'object' => 'object_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'object_' => 'object',
    ];

    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'product' => [
            'maxLength' => 5000,
        ],
        'reference' => [
            'maxLength' => 5000,
        ],
        'tax_code' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The line item amount in the [smallest currency unit](https://docs.stripe.com/currencies#minor-units). If `tax_behavior=inclusive`, then this amount includes taxes. Otherwise, taxes were calculated on top of this amount.
     */
    public int $amount;
    /**
     * The amount of tax calculated for this line item, in the [smallest currency unit](https://docs.stripe.com/currencies#minor-units).
     */
    public int $amount_tax;
    /**
     * Unique identifier for the object.
     */
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    /**
     * If the object exists in live mode, the value is `true`. If the object exists in test mode, the value is `false`.
     */
    public bool $livemode;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
     */
    public ?\StripeSDK\DTOs\Tax\TransactionLineItem\MetadataMap $metadata;
    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Tax\TransactionLineItem\ObjectEnum $object_;
    /**
     * The ID of an existing [Product](https://docs.stripe.com/api/products/object).
     */
    public ?string $product {
        set {
            $this->assigning('product', $value);
            $this->product = $value;
        }
    }
    /**
     * The number of units of the item being purchased. For reversals, this is the quantity reversed.
     */
    public int $quantity;
    /**
     * A custom identifier for this line item in the transaction.
     */
    public string $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }
    /**
     * If `type=reversal`, contains information about what was reversed.
     */
    public ?\StripeSDK\DTOs\TaxProduct\ResourceTaxTransactionLineItemResourceReversal $reversal;
    /**
     * Specifies whether the `amount` includes taxes. If `tax_behavior=inclusive`, then the amount includes taxes.
     */
    public \StripeSDK\Enums\Tax\TransactionLineItem\TaxBehaviorEnum $tax_behavior;
    /**
     * The [tax code](https://docs.stripe.com/tax/tax-categories) ID used for this resource.
     */
    public string $tax_code {
        set {
            $this->assigning('tax_code', $value);
            $this->tax_code = $value;
        }
    }
    /**
     * If `reversal`, this line item reverses an earlier transaction.
     */
    public \StripeSDK\Enums\Tax\TransactionLineItem\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'amount_tax' => is_int($value) ? $this->amount_tax = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'livemode' => is_bool($value) ? $this->livemode = $value : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object_ = \StripeSDK\Enums\Tax\TransactionLineItem\ObjectEnum::from($value) : parent::assignMember($name, $value),
            'product' => $value === null || is_string($value) ? $this->product = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'reference' => is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            'reversal' => $value === null || $value instanceof \stdClass ? $this->reversal = $value === null ? null : new \StripeSDK\DTOs\TaxProduct\ResourceTaxTransactionLineItemResourceReversal($value) : parent::assignMember($name, $value),
            'tax_behavior' => is_string($value) ? $this->tax_behavior = \StripeSDK\Enums\Tax\TransactionLineItem\TaxBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'tax_code' => is_string($value) ? $this->tax_code = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Tax\TransactionLineItem\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
