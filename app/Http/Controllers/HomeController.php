<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('featured', true)->where('stock_status', 'in_stock')->limit(8)->get();
        $latestProducts = Product::where('stock_status', 'in_stock')->orderBy('created_at', 'desc')->limit(8)->get();
        $categories = Category::where('status', true)->get();
        
        return view('home.index', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    public function about()
    {
        return view('home.about');
    }

    public function contact()
    {
        return view('home.contact');
    }
}