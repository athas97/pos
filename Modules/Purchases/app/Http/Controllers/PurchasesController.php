<?php

namespace Modules\Purchases\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Modules\Purchases\Models\Purchase;
use Modules\Products\Models\Product;
use Modules\Products\Models\ProductBatch;
use Illuminate\Support\Facades\DB;

class PurchasesController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'items.product', 'user']);

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $perPage = $request->get('per_page', 15);
        $purchases = $query->paginate($perPage);

        return $this->successResponse($purchases);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'nullable|exists:product_batches,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $purchase = new Purchase();
            $purchase->supplier_id = $validated['supplier_id'];
            $purchase->user_id = $request->user()->id;
            $purchase->status = 'completed';

            $total = 0;
            foreach ($validated['items'] as $itemData) {
                $subtotal = $itemData['price'] * $itemData['quantity'];
                $total += $subtotal;

                // Create or update batch and stock
                if (!empty($itemData['batch_id'])) {
                    $batch = ProductBatch::findOrFail($itemData['batch_id']);
                    $batch->quantity += $itemData['quantity'];
                    $batch->save();
                } else {
                    // Create new batch
                    $batch = ProductBatch::create([
                        'product_id' => $itemData['product_id'],
                        'batch_number' => 'BATCH-' . strtoupper(uniqid()),
                        'purchase_price' => $itemData['price'],
                        'quantity' => $itemData['quantity'],
                    ]);
                    $itemData['batch_id'] = $batch->id;
                }
            }

            $purchase->total = $total;
            $purchase->save();

            foreach ($validated['items'] as $itemData) {
                $purchase->items()->create([
                    'product_id' => $itemData['product_id'],
                    'batch_id' => $itemData['batch_id'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'subtotal' => $itemData['price'] * $itemData['quantity'],
                ]);
            }

            DB::commit();
            return $this->successResponse($purchase->load(['supplier', 'items.product', 'user']), 'Purchase created successfully', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function show($id)
    {
        $purchase = Purchase::with(['supplier', 'items.product', 'user'])->findOrFail($id);
        return $this->successResponse($purchase);
    }
}
