@extends('layouts.app')

@section('title', $subcategory->name . ' - ' . $subcategory->category->name . ' - LokaPreloved')
@section('description', $subcategory->description)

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
            <li>
                <a href="{{ route('categories.show', $subcategory->category->slug) }}" class="hover:text-emerald-600 transition-colors">
                    {{ $subcategory->category->name }}
                </a>
            </li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium">{{ $subcategory->name }}</li>
        </ol>
    </nav>

    <!-- Subcategory Header - Compact -->
    <div class="mb-8 bg-gray-900 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <a href="{{ route('categories.show', $subcategory->category->slug) }}"
               class="inline-flex items-center gap-2 text-sm text-gray-300 hover:text-white transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                {{ $subcategory->category->name }}
            </a>
            <span class="text-xs bg-white bg-opacity-20 px-3 py-1 rounded-full">
                {{ $products->total() }} Produk
            </span>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold">{{ $subcategory->name }}</h1>

        @if($subcategory->description)
        <p class="text-gray-300 text-sm mt-2">{{ $subcategory->description }}</p>
        @endif
    </div>

    <!-- Products -->
    @if($products->count() > 0)
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-gray-600">
                Menampilkan <span class="font-semibold">{{ $products->count() }}</span> dari <span class="font-semibold">{{ $products->total() }}</span> produk
            </p>

            <select class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option>Terbaru</option>
                <option>Harga Tertinggi</option>
                <option>Harga Terendah</option>
                <option>Populer</option>
            </select>
        </div>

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
            <p class="text-gray-500 text-sm mb-4">Produk untuk {{ $subcategory->name }} sedang dalam proses</p>
            <a href="{{ route('categories.show', $subcategory->category->slug) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors text-sm">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    @endif
</section>

@endsection
