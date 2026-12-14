<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        $query = Order::with(['member', 'user'])->latest();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $orders = $query->get();
        $totalIncome = $orders->sum('total_price');

        return view('reports.transactions', compact('orders', 'totalIncome'));
    }

    public function products()
    {
        $products = Product::orderBy('name', 'asc')->get();
        $totalAsset = $products->sum(fn ($p) => $p->price * $p->stock);

        return view('reports.products', compact('products', 'totalAsset'));
    }

    public function members()
    {
        $members = Member::withCount('orders')->withSum('orders', 'total_price')->orderBy('name', 'asc')->get();

        return view('reports.members', compact('members'));
    }
}