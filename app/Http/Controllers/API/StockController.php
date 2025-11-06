<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockRequest;
use App\Models\Stock;
use Illuminate\Http\JsonResponse;

class StockController extends Controller
{
    /**
     * POST /api/stock
     * Body: { product_id, warehouse_id, quantity, expires_at (nullable ISO8601) }
     */
    public function store(StoreStockRequest $request): JsonResponse
    {
        $payload = $request->only(['product_id', 'warehouse_id', 'quantity', 'expires_at']);

        // update or create a stock row for product+warehouse+expires_at
        $stock = Stock::updateOrCreate(
            [
                'product_id' => $payload['product_id'],
                'warehouse_id' => $payload['warehouse_id'],
                'expires_at' => $payload['expires_at'] ?? null,
            ],
            [
                'quantity' => $payload['quantity'],
            ]
        );

        return response()->json(['stock' => $stock], 201);
    }
}
