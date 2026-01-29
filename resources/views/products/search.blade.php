@extends('layouts.app')

@section('title', 'Hasil Pencarian: ' . $search . ' - RachaEndless')

@section('content')

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-6">
    <!-- Search Info -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold mb-3">
            Hasil Pencarian: "<span class="text-primary-600">{{ $search }}</span>"
        </h1>
        <p class="text-gray-600">Ditemukan {{ $products->total() }} produk</p>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <i class="fa-solid fa-search text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-2">Tidak ada produk yang ditemukan</p>
            <p class="text-gray-400 text-sm mb-6">Coba gunakan kata kunci yang berbeda</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                Kembali ke Home
            </a>
        </div>
    @endif
</section>

@endsection
