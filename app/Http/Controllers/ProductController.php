<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['subcategory.category', 'images', 'attributes'])
            ->firstOrFail();

        // Increment views
        $product->incrementViews();

        // Related products
        $relatedProducts = Product::active()
            ->inStock()
            ->where('subcategory_id', $product->subcategory_id)
            ->where('id', '!=', $product->id)
            ->with('primaryImage')
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $products = Product::active()
            ->inStock()
            ->search($search)
            ->with(['subcategory.category', 'primaryImage'])
            ->paginate(12);

        return view('products.search', compact('products', 'search'));
    }
}
