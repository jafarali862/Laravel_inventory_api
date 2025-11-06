<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Carbon\Carbon;

class WarehouseController extends Controller
{
    /**
     * GET /api/warehouses/{id}/report
     * Returns product totals and near-expiry items (within 7 days)
     */
    public function report($id)
    {
        $warehouse = Warehouse::with(['stock.product'])->findOrFail($id);

        $now = Carbon::now();
        $seven = $now->copy()->addDays(7);

        $products = $warehouse->stock->groupBy('product_id')->map(function ($rows) use ($seven) {
            $product = $rows->first()->product;
            $total = $rows->sum('quantity');

            $nearExpiry = $rows->filter(function ($r) use ($seven) {
                if (!$r->expires_at) {
                    return false;
                }

                // Convert string to Carbon before comparing
                $expiryDate = Carbon::parse($r->expires_at);

                return $expiryDate->lessThanOrEqualTo($seven);
            })->map(function ($r) {
                return [
                    'id' => $r->id,
                    'quantity' => $r->quantity,
                    'expires_at' => $r->expires_at ? Carbon::parse($r->expires_at)->toDateTimeString() : null,
                ];
            })->values();

            return [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                ],
                'total_quantity' => $total,
                'near_expiry' => $nearExpiry,
            ];
        })->values();

        $totalQuantity = $warehouse->stock->sum('quantity');
        $distinctProducts = $warehouse->stock->pluck('product_id')->unique()->count();

        $efficiency = null;
        if ($totalQuantity > 0) {
            $efficiency = round($distinctProducts / $totalQuantity, 4);
        }

        return response()->json([
            'warehouse' => [
                'id' => $warehouse->id,
                'name' => $warehouse->name,
                'latitude' => $warehouse->latitude,
                'longitude' => $warehouse->longitude,
            ],
            'summary' => [
                'distinct_products' => $distinctProducts,
                'total_quantity' => $totalQuantity,
                'efficiency' => $efficiency,
            ],
            'products' => $products,
        ]);
    }
}
