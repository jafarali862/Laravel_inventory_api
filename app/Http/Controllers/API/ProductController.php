<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\DynamicPricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected DynamicPricingService $pricing;

    public function __construct(DynamicPricingService $pricing)
    {
        $this->pricing = $pricing;
    }

    /**
     * GET /api/products
     * Authenticated.
     * Returns paginated products each with dynamic price calculation.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $products = Product::with('stock')->paginate($perPage);

        $data = $products->getCollection()->map(function (Product $p) {
            $calc = $this->pricing->calculate($p);
            return [
                'id' => $p->id,
                'sku' => $p->sku,
                'name' => $p->name,
                'description' => $p->description,
                'base_price' => (float) $p->base_price,
                'dynamic' => $calc,
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $products->currentPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }
}
