<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index(Request $request)
{
    $query = Product::where('stock_status', 'in_stock');
    
    // Category filter
    if ($request->has('category')) {
        $category = Category::where('slug', $request->category)->first();
        if ($category) {
            $query->where('category_id', $category->id);
        }
    }
    
    // Price filter
    if ($request->has('min_price')) {
        $query->where(function($q) use ($request) {
            $q->where('sale_price', '>=', $request->min_price)
              ->orWhere('regular_price', '>=', $request->min_price);
        });
    }
    
    if ($request->has('max_price')) {
        $query->where(function($q) use ($request) {
            $q->where('sale_price', '<=', $request->max_price)
              ->orWhere('regular_price', '<=', $request->max_price);
        });
    }
    
    // Sorting
    switch ($request->get('sort')) {
        case 'price_asc':
            $query->orderByRaw('COALESCE(sale_price, regular_price) ASC');
            break;
        case 'price_desc':
            $query->orderByRaw('COALESCE(sale_price, regular_price) DESC');
            break;
        case 'newest':
            $query->orderBy('created_at', 'DESC');
            break;
        case 'name':
            $query->orderBy('name', 'ASC');
            break;
        default:
            $query->orderBy('created_at', 'DESC');
            break;
    }
    
    $products = $query->paginate(12);
    $categories = Category::where('status', true)->get();
    
    return view('products.index', compact('products', 'categories'));
}

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock_status', 'in_stock')
            ->limit(4)
            ->get();
            
        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('status', true)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->where('stock_status', 'in_stock')
            ->paginate(12);
        $categories = Category::where('status', true)->get();
        
        return view('products.category', compact('category', 'products', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('short_description', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->where('stock_status', 'in_stock')
            ->paginate(12);
        
        return view('products.search', compact('products', 'query'));
    }
}