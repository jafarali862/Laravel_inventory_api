<?php
namespace App\Services;


use App\Models\Product;
use Carbon\Carbon;


class DynamicPricingService
{
/**
* Calculate dynamic price for a product aggregated across all stock rows.
* Returns array with 'price' and breakdown 'adjustments'.
*/
public function calculate(Product $product): array
{
// Gather stock rows for product across warehouses
$now = Carbon::now();
$seven = $now->copy()->addDays(7);


$stockRows = $product->stock()->whereNull('deleted_at')->get();


$totalQuantity = $stockRows->sum('quantity');


$base = (float) $product->base_price;
$price = $base;
$adjustments = [];


// Rule: global stock based adjustments
if ($totalQuantity < 10) {
$price *= 1.30; // +30%
$adjustments[] = ['rule'=>'low_stock','percent'=>30];
} elseif ($totalQuantity >= 10 && $totalQuantity <= 50) {
$price *= 1.10; // +10%
$adjustments[] = ['rule'=>'moderate_stock','percent'=>10];
} elseif ($totalQuantity > 100) {
$price *= 0.80; // -20%
$adjustments[] = ['rule'=>'surplus_stock','percent'=>-20];
}


// Now compute expiration discount on proportion of qty that expires within 7 days
$expiringQty = $stockRows->filter(function($r) use ($seven) {
return $r->expires_at && $r->expires_at->lessThanOrEqualTo($seven);
})->sum('quantity');


if ($expiringQty > 0) {
// reduce price for the expiring portion by 25%.
// We'll compute an effective price by weighting:
$nonExpiringQty = max(0, $totalQuantity - $expiringQty);
if ($totalQuantity > 0) {
$expiringWeight = $expiringQty / $totalQuantity;
// apply -25% to expiring-weight of price
$price = ($price * (1 - $expiringWeight * 0.25));
$adjustments[] = ['rule'=>'near_expiry','percent'=>-25,'affected_qty'=>$expiringQty];
}
}


return [
'base_price' => round($base,2),
'dynamic_price' => round($price,2),
'total_quantity' => (int)$totalQuantity,
'adjustments' => $adjustments,
];
}
}