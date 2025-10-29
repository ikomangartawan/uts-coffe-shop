<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        $recentOrders = Order::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalOrders',
            'recentOrders'
        ));
    }
}
