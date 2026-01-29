@extends('layouts.app')

@section('title', $subcategory->name . ' - ' . $subcategory->category->name . ' - RachaEndless')
@section('description', $subcategory->description)

@section('content')

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center gap-2 text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-primary-600">Home</a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li><a href="{{ route('categories.show', $subcategory->category->slug) }}" class="hover:text-primary-600">
                {{ $subcategory->category->name }}
            </a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium">{{ $subcategory->name }}</li>
        </ol>
    </nav>

    <!-- Subcategory Header -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold mb-3">{{ $subcategory->name }}</h1>
        @if($subcategory->description)
        <p class="text-gray-600">{{ $subcategory->description }}</p>
        @endif
    </div>

    <!-- Products -->
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold">Produk Tersedia</h2>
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
            <p class="text-gray-500">Belum ada produk di subkategori ini</p>
            <a href="{{ route('categories.show', $subcategory->category->slug) }}" class="inline-block mt-4 text-primary-600 hover:underline">
                ← Kembali ke {{ $subcategory->category->name }}
            </a>
        </div>
    @endif
</section>

@endsection
