<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalMembers    = Member::count();
        $totalUsers      = User::count();
        $totalOrders     = Order::count();
        $totalRevenue    = Order::sum('total_price');
        $recentOrders    = Order::with('member')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalCategories',
            'totalMembers',
            'totalUsers',
            'totalOrders',
            'totalRevenue',
            'recentOrders'
        ));
    }
}