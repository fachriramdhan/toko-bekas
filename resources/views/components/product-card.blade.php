@props(['product'])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <a href="{{ route('products.show', $product->slug) }}">
        <div class="aspect-square overflow-hidden bg-gray-100">
            @if($product->primaryImage)
                <img
                    src="{{ $product->primaryImage->url }}"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover"
                    loading="lazy"
                    onerror="this.onerror=null; this.src='https://via.placeholder.com/400x400/e5e7eb/6b7280?text=No+Image';"
                />
            @else
                <img
                    src="https://via.placeholder.com/400x400/e5e7eb/6b7280?text=No+Image"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover"
                />
            @endif
        </div>
    </a>

    <div class="p-3">
        <h3 class="text-sm font-semibold line-clamp-1">{{ $product->name }}</h3>

        <!-- Harga & Tombol + sejajar -->
        <div class="flex items-center justify-between mt-1">
            <p class="text-sm text-gray-600">{{ $product->formatted_price }}</p>
            <button
                onclick="window.location.href='{{ route('products.show', $product->slug) }}'"
                class="w-7 h-7 flex items-center justify-center rounded-full bg-emerald-500 text-white hover:bg-emerald-600 transition text-xs"
            >
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="flex gap-2 mt-3">
            @if($product->whatsapp_link)

                <a href="{{ $product->whatsapp_link }}"
                target="_blank"
                class="flex-1 text-center px-2 py-1 bg-emerald-500 text-white rounded text-xs truncate hover:bg-emerald-600 transition"
            >
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            @endif

            @if($product->shopee_link)

                <a href="{{ $product->shopee_link }}"
                target="_blank"
                class="flex-1 text-center px-2 py-1 bg-orange-500 text-white rounded text-xs truncate hover:bg-orange-600 transition"
            >
                <i class="fa-solid fa-bag-shopping"></i> Shopee
            </a>
            @endif
        </div>
    </div>
</div>
