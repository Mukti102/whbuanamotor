<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::count();
        $suppliers = Supplier::count();
        $products = Product::where('stock_cly', '<=', 10)->where('stock_cly', '<=', 10)->get();
        return view('dashboard', compact('users', 'suppliers', 'products'));
    }
}
