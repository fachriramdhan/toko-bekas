<footer class="border-t border-gray-200 bg-white mt-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-2 md:grid-cols-4 gap-8 text-sm">

        <!-- Brand -->
        <div class="col-span-2 md:col-span-1">
            <div class="flex items-center gap-2 mb-3">
                <i class="fa-solid fa-bag-shopping text-primary-600 text-xl"></i>
                <span class="text-lg font-bold text-gray-800">LokaPreloved</span>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed">
                Temukan fashion preloved dan barang bekas berkualitas dengan harga ramah kantong. 🌿✨
            </p>
        </div>

        <!-- Kategori -->
        <div>
            <h4 class="font-semibold mb-3 text-gray-800">Kategori</h4>
            <ul class="space-y-2 text-gray-600">
                @foreach(\App\Models\Category::active()->orderBy('order')->limit(5)->get() as $category)
                <li>
                    <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-primary-600">
                        <i class="{{ $category->icon }} mr-1"></i>
                        {{ $category->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Bantuan -->
        <div>
            <h4 class="font-semibold mb-3 text-gray-800">Bantuan</h4>
            <ul class="space-y-2 text-gray-600">
                <li><a href="#" class="hover:text-primary-600">📦 Cara Belanja</a></li>
                <li><a href="#" class="hover:text-primary-600">❓ FAQ</a></li>
                <li><a href="#" class="hover:text-primary-600">📞 Kontak Kami</a></li>
                <li><a href="#" class="hover:text-primary-600">🔒 Kebijakan Privasi</a></li>
            </ul>
        </div>

        <!-- Newsletter & Social -->
        <div class="col-span-2 md:col-span-1">
            <h4 class="font-semibold mb-3 text-gray-800">Stay Connected</h4>
            <p class="text-gray-600 text-sm mb-3">
                Dapatkan update produk terbaru langsung ke email kamu.
            </p>
            <form class="flex gap-2 mb-4">
                <input
                    type="email"
                    placeholder="Email kamu..."
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none"
                />
                <button
                    type="submit"
                    class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700"
                >
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
            <div class="flex gap-4 text-gray-600 text-lg">
                <a href="#" class="hover:text-primary-600"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-primary-600"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="hover:text-primary-600"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" class="hover:text-primary-600"><i class="fa-brands fa-tiktok"></i></a>
            </div>
        </div>
    </div>

    <!-- Bottom -->
    <div class="text-center text-xs text-gray-500 py-4 border-t border-gray-200">
        © {{ date('Y') }} <span class="font-semibold text-gray-700">LokaPreloved</span>. All rights reserved.
    </div>
</footer>
