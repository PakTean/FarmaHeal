<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->is_admin) {
            $totalProducts = Product::count();
            $totalCategories = Category::count();
            $totalUsers = User::count();
            
            $latestProducts = Product::with('category')->latest()->take(5)->get();
            
            return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalUsers', 'latestProducts'));
        }

        $recommendedProducts = Product::with('category')->inRandomOrder()->take(4)->get();
        return view('dashboard', compact('recommendedProducts'));
    }
}
