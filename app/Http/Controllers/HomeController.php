<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()
            ->with('activeSubcategories')
            ->orderBy('order')
            ->get();

        $products = Product::active()
            ->inStock()
            ->with(['subcategory.category', 'primaryImage'])
            ->latest()
            ->paginate(12);

        $featuredProducts = Product::active()
            ->inStock()
            ->with(['subcategory.category', 'primaryImage'])
            ->orderBy('views', 'desc')
            ->limit(8)
            ->get();

        return view('home', compact('categories', 'products', 'featuredProducts'));
    }
}
