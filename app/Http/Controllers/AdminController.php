<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::query()->count();
        $products = Product::query()->count();
        $orders = Order::query()->count();

        return Inertia::render('Admin/Dashboard',
            compact('users','products','orders'));
    }
}
