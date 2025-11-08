<?php

namespace Modules\Stock\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Modules\Products\Models\ProductBatch;
use Modules\Products\Models\Product;

class StockController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = ProductBatch::with('product');

        if ($request->has('product_id')) {
            $query->where('product_id', $request->get('product_id'));
        }

        if ($request->has('low_stock')) {
            $query->where('quantity', '<', 10); // Low stock threshold
        }

        $perPage = $request->get('per_page', 15);
        $batches = $query->paginate($perPage);

        return $this->successResponse($batches);
    }

    public function show($id)
    {
        $batch = ProductBatch::with('product')->findOrFail($id);
        return $this->successResponse($batch);
    }

    public function lowStockAlerts()
    {
        $lowStockBatches = ProductBatch::with('product')
            ->where('quantity', '<', 10)
            ->get();

        return $this->successResponse($lowStockBatches);
    }

    public function productStock($productId)
    {
        $product = Product::with('batches')->findOrFail($productId);
        return $this->successResponse([
            'product' => $product,
            'total_stock' => $product->total_stock,
        ]);
    }
}
