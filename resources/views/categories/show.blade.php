@extends('layouts.app')

@section('title', $category->name . ' - RachaEndless')
@section('description', $category->description)

@section('content')

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center gap-2 text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-primary-600">Home</a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium">{{ $category->name }}</li>
        </ol>
    </nav>

    <!-- Category Header -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-3">
            <i class="{{ $category->icon }} text-3xl text-primary-600"></i>
            <h1 class="text-2xl md:text-3xl font-bold">{{ $category->name }}</h1>
        </div>
        @if($category->description)
        <p class="text-gray-600">{{ $category->description }}</p>
        @endif
    </div>

    <!-- Subcategories -->
    @if($category->activeSubcategories->count() > 0)
    <div class="mb-8">
        <h2 class="text-lg font-semibold mb-4">Pilih Subkategori</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($category->activeSubcategories as $subcategory)
            <a href="{{ route('subcategories.show', [$category->slug, $subcategory->slug]) }}"
               class="p-4 bg-white border border-gray-200 rounded-lg hover:border-primary-500 hover:shadow-md transition text-center">
                <p class="font-medium text-gray-900">{{ $subcategory->name }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Products -->
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold">Semua Produk</h2>
        <span class="text-sm text-gray-500">{{ $products->total() }} produk</span>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <i class="fa-solid fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Belum ada produk di kategori ini</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 text-primary-600 hover:underline">
                ← Kembali ke Home
            </a>
        </div>
    @endif
</section>

@endsection
