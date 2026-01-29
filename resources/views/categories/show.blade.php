@extends('layouts.app')

@section('title', $category->name . ' - LokaPreloved')
@section('description', $category->description)

@section('content')

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center gap-2 text-gray-500">
            <li>
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">
                    <i class="fa-solid fa-home"></i> Home
                </a>
            </li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium">{{ $category->name }}</li>
        </ol>
    </nav>

    <!-- Category Header - Compact -->
    <div class="mb-8 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-1">
                    <i class="{{ $category->icon }} mr-2"></i>{{ $category->name }}
                </h1>
                @if($category->description)
                <p class="text-emerald-50 text-sm">{{ $category->description }}</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold">{{ $products->total() }}</p>
                <p class="text-emerald-100 text-sm">Produk</p>
            </div>
        </div>
    </div>

    <!-- Subcategories - Compact Chips Style -->
    @if($category->activeSubcategories->count() > 0)
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <h2 class="text-lg font-bold text-gray-900">Subkategori</h2>
            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">{{ $category->activeSubcategories->count() }}</span>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach($category->activeSubcategories as $subcategory)
            <a href="{{ route('subcategories.show', [$category->slug, $subcategory->slug]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition-all text-sm font-medium group">
                <span>{{ $subcategory->name }}</span>
                <i class="fa-solid fa-arrow-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Products Section -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">Semua Produk</h2>

            <select class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option>Terbaru</option>
                <option>Harga Tertinggi</option>
                <option>Harga Terendah</option>
                <option>Populer</option>
            </select>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-xl">
                <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500 text-sm mb-4">Produk sedang dalam proses penambahan</p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors text-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Home
                </a>
            </div>
        @endif
    </div>
</section>

@endsection
