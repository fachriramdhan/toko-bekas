@extends('layouts.app')

@section('title', $product->name . ' - RachaEndless')
@section('description', $product->description)

@section('content')

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center gap-2 text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-primary-600">Home</a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li><a href="{{ route('categories.show', $product->subcategory->category->slug) }}" class="hover:text-primary-600">
                {{ $product->subcategory->category->name }}
            </a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li><a href="{{ route('subcategories.show', [$product->subcategory->category->slug, $product->subcategory->slug]) }}" class="hover:text-primary-600">
                {{ $product->subcategory->name }}
            </a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium truncate max-w-xs">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Product Images -->
        <div>
            <div class="sticky top-20">
                <!-- Main Image -->
                <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 mb-4">
                    @if($product->images->count() > 0)
                        <img
                            id="main-image"
                            src="{{ $product->primaryImage->url ?? $product->images->first()->url }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                        />
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-image text-6xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Images -->
                @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $image)
                    <button
                        onclick="changeImage('{{ $image->url }}')"
                        class="aspect-square rounded-lg overflow-hidden border-2 border-transparent hover:border-primary-500 transition"
                    >
                        <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">
                {{ $product->name }}
            </h1>

            <!-- Condition Badge -->
            <div class="mb-4">
                <span class="inline-block px-3 py-1 text-sm rounded-full font-medium
                    {{ $product->condition === 'new' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $product->condition === 'like_new' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $product->condition === 'good' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $product->condition === 'fair' ? 'bg-orange-100 text-orange-700' : '' }}
                    {{ $product->condition === 'poor' ? 'bg-red-100 text-red-700' : '' }}
                ">
                    Kondisi: {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                </span>
            </div>

            <!-- Price -->
            <div class="mb-6">
                <p class="text-3xl font-bold text-primary-600">{{ $product->formatted_price }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fa-solid fa-eye mr-1"></i>
                    {{ $product->views }} kali dilihat
                </p>
            </div>

            <!-- Stock Status -->
            <div class="mb-6">
                @if($product->stock > 0)
                    <p class="text-green-600 font-medium">
                        <i class="fa-solid fa-check-circle mr-1"></i>
                        Stok Tersedia ({{ $product->stock }} unit)
                    </p>
                @else
                    <p class="text-red-600 font-medium">
                        <i class="fa-solid fa-times-circle mr-1"></i>
                        Stok Habis
                    </p>
                @endif
            </div>

            <!-- Description -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-900 mb-2">Deskripsi</h3>
                <p class="text-gray-700 leading-relaxed">
                    {{ $product->description ?? 'Tidak ada deskripsi' }}
                </p>
            </div>

            <!-- Attributes/Specifications -->
            @if($product->attributes->count() > 0)
            <div class="mb-6 bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 mb-3">Spesifikasi</h3>
                <div class="space-y-2">
                    @foreach($product->attributes as $attribute)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">{{ $attribute->attribute_key }}</span>
                        <span class="text-gray-900 font-medium">{{ $attribute->attribute_value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="space-y-3">
                @if($product->whatsapp_link)
                <a
                    href="{{ $product->whatsapp_link }}"
                    target="_blank"
                    class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-medium"
                >
                    <i class="fab fa-whatsapp text-xl"></i>
                    Hubungi via WhatsApp
                </a>
                @endif

                @if($product->shopee_link)
                <a
                    href="{{ $product->shopee_link }}"
                    target="_blank"
                    class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium"
                >
                    <i class="fa-solid fa-bag-shopping text-xl"></i>
                    Beli di Shopee
                </a>
                @endif
            </div>

            <!-- Category Info -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    Kategori:
                    <a href="{{ route('categories.show', $product->subcategory->category->slug) }}" class="text-primary-600 hover:underline">
                        {{ $product->subcategory->category->name }}
                    </a>
                    <i class="fa-solid fa-chevron-right text-xs mx-1"></i>
                    <a href="{{ route('subcategories.show', [$product->subcategory->category->slug, $product->subcategory->slug]) }}" class="text-primary-600 hover:underline">
                        {{ $product->subcategory->name }}
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="mt-12">
        <h2 class="text-xl font-bold mb-6">Produk Terkait</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($relatedProducts as $relatedProduct)
                <x-product-card :product="$relatedProduct" />
            @endforeach
        </div>
    </section>
    @endif
</section>

@endsection

@push('scripts')
<script>
function changeImage(url) {
    document.getElementById('main-image').src = url;
}
</script>
@endpush
