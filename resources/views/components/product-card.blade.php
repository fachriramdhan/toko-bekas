@props(['product'])

<div class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-xl hover:border-emerald-500 transition-all duration-300 transform hover:-translate-y-1">
    <a href="{{ route('products.show', $product->slug) }}">
        <div class="aspect-square overflow-hidden bg-gray-100 relative">
            @if($product->primaryImage)
                <img
                    src="{{ $product->primaryImage->url }}"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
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

            <!-- Overlay saat hover -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"></div>

            <!-- Quick View Badge -->
            <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <span class="px-3 py-1 bg-white text-emerald-600 text-xs font-semibold rounded-full shadow-lg">
                    Lihat Detail
                </span>
            </div>
        </div>
    </a>

    <div class="p-3">
        <h3 class="text-sm font-semibold line-clamp-1 group-hover:text-emerald-600 transition-colors">
            {{ $product->name }}
        </h3>

        <!-- Harga & Tombol + sejajar -->
        <div class="flex items-center justify-between mt-2">
            <p class="text-base font-bold text-emerald-600">{{ $product->formatted_price }}</p>
            <button
                onclick="window.location.href='{{ route('products.show', $product->slug) }}'"
                class="w-8 h-8 flex items-center justify-center rounded-full bg-emerald-500 text-white hover:bg-emerald-600 transition-all hover:scale-110"
            >
                <i class="fa-solid fa-plus text-sm"></i>
            </button>
        </div>

        <div class="flex gap-2 mt-3">
            @if($product->whatsapp_link)

                <a href="{{ $product->whatsapp_link }}"
                target="_blank"
                class="flex-1 text-center px-2 py-1.5 bg-emerald-500 text-white rounded-lg text-xs font-medium hover:bg-emerald-600 transition-colors"
            >
                <i class="fab fa-whatsapp"></i> Whatsapp
            </a>
            @endif

            @if($product->shopee_link)

                <a href="{{ $product->shopee_link }}"
                target="_blank"
                class="flex-1 text-center px-2 py-1.5 bg-orange-500 text-white rounded-lg text-xs font-medium hover:bg-orange-600 transition-colors"
            >
                <i class="fa-solid fa-bag-shopping"></i> Shopee
            </a>
            @endif
        </div>
    </div>
</div>
