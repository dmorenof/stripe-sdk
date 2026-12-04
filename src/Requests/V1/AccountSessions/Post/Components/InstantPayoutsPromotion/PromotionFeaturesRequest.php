<?php

declare(strict_types=1);

namespace StripeSDK\Requests\V1\AccountSessions\Post\Components\InstantPayoutsPromotion;

/**
 * instant_payouts_promotion_features_param
 */
final class PromotionFeaturesRequest extends \SDKGenerator\Runtime\DTO
{
    public bool $disable_stripe_user_authentication;
    public bool $external_account_collection;
    public bool $instant_payouts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'disable_stripe_user_authentication' => is_bool($value) ? $this->disable_stripe_user_authentication = $value : parent::assignMember($name, $value),
            'external_account_collection' => is_bool($value) ? $this->external_account_collection = $value : parent::assignMember($name, $value),
            'instant_payouts' => is_bool($value) ? $this->instant_payouts = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
