<?php

namespace Modules\Reports\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Sales\Models\Sale;
use Modules\Purchases\Models\Purchase;
use Carbon\Carbon;

class ReportsController extends BaseApiController
{
    /**
     * Get sales report
     */
    public function sales(Request $request)
    {
        $query = Sale::with(['customer', 'items.product', 'user']);

        // Date range filter
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->get('start_date'));
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->get('end_date'));
        }

        // Status filter
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $sales = $query->get();

        $summary = [
            'total_sales' => $sales->count(),
            'total_amount' => $sales->sum('total'),
            'total_discount' => $sales->sum('discount'),
            'total_tax' => $sales->sum('tax'),
            'refunded_count' => $sales->where('status', 'refunded')->count(),
            'refunded_amount' => $sales->where('status', 'refunded')->sum('total'),
        ];

        return $this->successResponse([
            'summary' => $summary,
            'sales' => $sales,
        ]);
    }

    /**
     * Get purchases report
     */
    public function purchases(Request $request)
    {
        $query = Purchase::with(['supplier', 'items.product', 'user']);

        // Date range filter
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->get('start_date'));
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->get('end_date'));
        }

        // Status filter
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $purchases = $query->get();

        $summary = [
            'total_purchases' => $purchases->count(),
            'total_amount' => $purchases->sum('total'),
            'cancelled_count' => $purchases->where('status', 'cancelled')->count(),
        ];

        return $this->successResponse([
            'summary' => $summary,
            'purchases' => $purchases,
        ]);
    }

    /**
     * Get profit/loss report
     */
    public function profitLoss(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        // Calculate total sales
        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'refunded')
            ->get();

        $totalSales = $sales->sum('total');
        $totalSalesDiscount = $sales->sum('discount');
        $totalSalesTax = $sales->sum('tax');
        $netSales = $totalSales - $totalSalesDiscount;

        // Calculate total purchases
        $purchases = Purchase::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->get();

        $totalPurchases = $purchases->sum('total');

        // Calculate profit
        $grossProfit = $netSales - $totalPurchases;
        $profitMargin = $netSales > 0 ? ($grossProfit / $netSales) * 100 : 0;

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'sales' => [
                'total_sales' => $totalSales,
                'discount' => $totalSalesDiscount,
                'tax' => $totalSalesTax,
                'net_sales' => $netSales,
                'count' => $sales->count(),
            ],
            'purchases' => [
                'total_purchases' => $totalPurchases,
                'count' => $purchases->count(),
            ],
            'profit' => [
                'gross_profit' => $grossProfit,
                'profit_margin' => round($profitMargin, 2),
            ],
        ]);
    }

    /**
     * Get daily sales report
     */
    public function dailySales(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        $dailySales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'refunded')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total) as total'),
                DB::raw('SUM(discount) as discount'),
                DB::raw('SUM(tax) as tax')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return $this->successResponse($dailySales);
    }

    /**
     * Get top selling products
     */
    public function topProducts(Request $request)
    {
        $limit = $request->get('limit', 10);
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        $topProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate])
            ->where('sales.status', '!=', 'refunded')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get();

        return $this->successResponse($topProducts);
    }
}
