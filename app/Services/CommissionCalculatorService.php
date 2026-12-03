<?php

namespace App\Services;

use App\Models\User;
use App\Models\Bundle;
use App\Models\Coupon;
use App\Models\Course; // Assuming products can be courses too? Spec implies "Product Sold" which has preference_index. Usually Bundles have preference_index.
use App\Models\UserAffiliateSetting;
use App\Models\Setting; // Assuming Global Settings model
use Illuminate\Support\Facades\Log;

class CommissionCalculatorService
{
    /**
     * Calculate commission for a given sponsor and product (Bundle).
     *
     * @param User $sponsor
     * @param Bundle $product
     * @param float|null $actualAmount The actual amount paid (e.g., after promo coupon discount). If null, uses product's final price.
     * @param Coupon|null $coupon Applied coupon, if any. Prepaid coupons (package_id != null) preserve full commission; promo coupons scale proportionally.
     * @return float
     */
    public function calculateCommission(User $sponsor, Bundle $product, $actualAmount = null, ?Coupon $coupon = null)
    {
        // Determine proportional scale factor when a promotional (non-prepaid) coupon discounted the order
        $isPromoCoupon = $coupon && is_null($coupon->package_id);
        $referencePrice = (float) ($product->affiliate_price ?: $product->final_price ?: $product->website_price ?: 0);
        $scaleFactor = 1.0;

        if ($isPromoCoupon && !is_null($actualAmount) && $referencePrice > 0) {
            $scaleFactor = min(1.0, max(0.0, (float) $actualAmount / $referencePrice));
        }

        // For prepaid coupons, calculate commission on the full bundle price rather than discounted cash paid
        $effectiveAmount = ($coupon && !is_null($coupon->package_id)) ? null : ($isPromoCoupon ? null : $actualAmount);

        // 1. Check for Custom Commission Percentage Override
        $sponsorSettings = $sponsor->affiliateSettings;
        $productPrice = !is_null($effectiveAmount) ? $effectiveAmount : ($product->final_price ?? $product->website_price ?? 0);

        if ($sponsorSettings && !is_null($sponsorSettings->custom_commission_percentage)) {
            return round(($productPrice * ($sponsorSettings->custom_commission_percentage / 100)) * $scaleFactor, 2);
        }

        // 2. Identify Sponsor's Highest Purchased Bundle & Preference Index
        $sponsorHighestBundle = $sponsor->highestPurchasedBundle();
        $sponsorIndex = $sponsorHighestBundle ? (int) $sponsorHighestBundle->preference_index : 0;

        // 3. Identify Product Index
        $productIndex = $product->preference_index ?? 0;

        // 4. Calculate proper full and capped amounts considering flat/percentage
        $fullCommissionAmount = $product->commission_type === 'percentage'
            ? $productPrice * ($product->commission_value / 100)
            : $product->commission_value;

        Log::info("Commission Calc: Sponsor [{$sponsor->id}] Index: $sponsorIndex | Product [{$product->id}] Index: $productIndex | Scale: $scaleFactor");

        if ($productIndex <= $sponsorIndex) {
            // Full commission (scaled if promo coupon)
            return round(($fullCommissionAmount ?? 0) * $scaleFactor, 2);
        } else {
            // Capped Commission
            if ($sponsorHighestBundle) {
                $cappedAmount = $sponsorHighestBundle->commission_type === 'percentage'
                    ? $productPrice * ($sponsorHighestBundle->commission_value / 100)
                    : $sponsorHighestBundle->commission_value;
                return round(($cappedAmount ?? 0) * $scaleFactor, 2);
            }
            return 0;
        }
    }
}
