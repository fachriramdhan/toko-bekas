<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->with('activeSubcategories')
            ->firstOrFail();

        $products = Product::active()
            ->inStock()
            ->whereHas('subcategory', function($query) use ($category) {
                $query->where('category_id', $category->id);
            })
            ->with(['subcategory', 'primaryImage'])
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    public function subcategory($categorySlug, $subcategorySlug)
    {
        $subcategory = Subcategory::where('slug', $subcategorySlug)
            ->whereHas('category', function($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            })
            ->with('category')
            ->firstOrFail();

        $products = Product::active()
            ->inStock()
            ->where('subcategory_id', $subcategory->id)
            ->with('primaryImage')
            ->paginate(12);

        return view('subcategories.show', compact('subcategory', 'products'));
    }
}
