<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;

class ReportController extends Controller
{
    public function sales()
    {
        $orders = Order::where('status', '!=', 'cancelled')->get();

        return response()->json([
            'jumlah_pesanan' => $orders->count(),
            'total_buku_terjual' => $orders->sum('quantity'),
            'pendapatan' => $orders->sum('total_price'),
        ]);
    }
}
