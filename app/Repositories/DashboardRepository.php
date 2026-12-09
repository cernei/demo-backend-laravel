<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class DashboardRepository
{
    public function stockTotalItems(): int
    {
        return (int) DB::table('stock_items')->sum('quantity');
    }

    public function unprocessedOrders()
    {
        return DB::table('orders')
            ->select('id', 'email', 'status', 'total_amount', 'ordered_at', 'created_at')
            ->whereIn('status', ['pending', 'unprocessed'])
            ->orderByDesc('ordered_at')
            ->count();
    }

    public function bestSellingProduct()
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.id', 'products.name', DB::raw('SUM(order_items.quantity) as units_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('units_sold')
            ->first();
    }
}
