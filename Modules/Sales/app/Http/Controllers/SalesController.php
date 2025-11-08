<?php

namespace Modules\Sales\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Modules\Sales\Models\Sale;
use Modules\Sales\Models\Customer;
use Modules\Products\Models\Product;
use Modules\Products\Models\ProductBatch;
use Illuminate\Support\Facades\DB;

class SalesController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'items.product', 'user']);

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
    }

        $perPage = $request->get('per_page', 15);
        $sales = $query->paginate($perPage);

        return $this->successResponse($sales);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'nullable|exists:product_batches,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $sale = new Sale();
            $sale->customer_id = $validated['customer_id'] ?? null;
            $sale->user_id = $request->user()->id;
            $sale->discount = $validated['discount'] ?? 0;
            $sale->tax = $validated['tax'] ?? 0;
            $sale->status = 'completed';

            $total = 0;
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $price = $product->base_price;
                $quantity = $itemData['quantity'];
                $subtotal = $price * $quantity;
                $total += $subtotal;

                // Update stock if batch is specified
                if (!empty($itemData['batch_id'])) {
                    $batch = ProductBatch::findOrFail($itemData['batch_id']);
                    if ($batch->quantity < $quantity) {
                        throw new \Exception("Insufficient stock for batch {$batch->batch_number}");
                    }
                    $batch->quantity -= $quantity;
                    $batch->save();
                }
            }

            $sale->total = $total - ($sale->discount) + ($sale->tax);
            $sale->save();

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $sale->items()->create([
                    'product_id' => $itemData['product_id'],
                    'batch_id' => $itemData['batch_id'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'price' => $product->base_price,
                    'subtotal' => $product->base_price * $itemData['quantity'],
                ]);
            }

            DB::commit();
            return $this->successResponse($sale->load(['customer', 'items.product', 'user']), 'Sale created successfully', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function show($id)
    {
        $sale = Sale::with(['customer', 'items.product', 'user'])->findOrFail($id);
        return $this->successResponse($sale);
    }

    public function refund(Request $request, $id)
    {
        $sale = Sale::with('items')->findOrFail($id);

        if ($sale->status === 'refunded') {
            return $this->errorResponse('Sale already refunded', 400);
        }

        DB::beginTransaction();
        try {
            // Restore stock
            foreach ($sale->items as $item) {
                if ($item->batch_id) {
                    $batch = ProductBatch::find($item->batch_id);
                    if ($batch) {
                        $batch->quantity += $item->quantity;
                        $batch->save();
                    }
                }
            }

            $sale->status = 'refunded';
            $sale->save();

            DB::commit();
            return $this->successResponse($sale->load(['customer', 'items.product', 'user']), 'Sale refunded successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function invoice($id)
    {
        $sale = Sale::with(['customer', 'items.product', 'user'])->findOrFail($id);
        return $this->successResponse($sale);
    }
}
