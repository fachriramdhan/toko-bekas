@extends('layouts.app')

@section('title', 'LokaPreloved')

@section('content')

<!-- Category -->
<section class="mx-auto max-w-7xl px-3 sm:px-4 mt-4">
    <div class="flex gap-2 overflow-x-auto pb-2 text-sm scrollbar-hide" id="category-buttons">
        <a href="{{ route('home') }}"
           class="px-4 py-2 rounded-full whitespace-nowrap {{ !request('category') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'bg-gray-100 hover:bg-gray-200' }}">
            Semua
        </a>
        @foreach($categories as $category)
        <a href="{{ route('categories.show', $category->slug) }}"
           class="px-4 py-2 rounded-full whitespace-nowrap bg-gray-100 hover:bg-gray-200">
            {{ $category->name }}
        </a>
        @endforeach
    </div>
</section>

<!-- Banner dengan Gambar Responsif -->
<section class="mx-auto max-w-7xl px-3 sm:px-4 mt-6">
    <div class="relative overflow-hidden rounded-2xl h-40 sm:h-52 md:h-64 flex items-center justify-center text-center shadow-lg">
        <!-- Background Image -->
        <img
            src="https://img.freepik.com/premium-photo/rack-thrift-store-clothing-background_641503-105273.jpg"
            alt="Fashion Banner"
            class="absolute inset-0 w-full h-full object-cover"
        />

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40"></div>

        <!-- Content -->
        <div class="relative z-10 text-white px-2">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight">
                🛍️ LokaPreloved — for the endlessly fashionable you
            </h2>
        </div>
    </div>
</section>

<!-- Produk -->
<section class="mx-auto max-w-7xl px-3 sm:px-4 mt-6">
    <h2 class="text-lg font-bold mb-4">Katalog Produk</h2>

    @if($products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="product-list">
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
            <p class="text-gray-500">Belum ada produk tersedia</p>
        </div>
    @endif
</section>

@endsection

@push('styles')
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endpush
