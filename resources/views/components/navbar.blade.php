<header class="border-b border-gray-200 bg-white sticky top-0 z-50">
    <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-xl font-bold text-emerald-600">LokaPreloved</a>

        <!-- Search (Desktop) -->
        <div class="hidden md:flex flex-1 mx-6">
            <form action="{{ route('products.search') }}" method="GET" class="w-full">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari produk..."
                    value="{{ request('search') }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                />
            </form>
        </div>

        <!-- Action icons -->
        <div class="flex items-center gap-4 text-gray-600 relative">
            <a href="#" class="hover:text-emerald-600 relative hidden md:block" onclick="showFavoritePopup(event)">
                <i class="fa-regular fa-heart text-xl"></i>
            </a>
            <a href="#" class="hover:text-emerald-600 relative hidden md:block" onclick="showUserPopup(event)">
                <i class="fa-regular fa-user text-xl"></i>
            </a>
        </div>
    </div>
</header>

<!-- Popup User -->
<div id="popup-user" class="fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-11/12 max-w-md p-6 transform scale-100">
        <h2 class="text-2xl font-extrabold text-emerald-600 mb-4 text-center">
            💌 Pesan Spesial
        </h2>
        <p class="text-gray-700 text-center text-sm sm:text-base">
            I love you, Ana 💖
        </p>
        <button
            class="mt-6 w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:from-emerald-600 hover:to-emerald-700 transition-all flex items-center justify-center gap-2"
            onclick="closeUserPopup()"
        >
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>
    </div>
</div>

<!-- Popup Favorite -->
<div id="popup-favorite" class="fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-11/12 max-w-md p-6 transform scale-100">
        <h2 class="text-2xl font-extrabold text-emerald-600 mb-4 text-center">
            💖 Favorit
        </h2>
        <p class="text-gray-700 text-center text-sm sm:text-base">
            You're my favorite, Ana. I swear to God 💌
        </p>
        <button
            class="mt-6 w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:from-emerald-600 hover:to-emerald-700 transition-all flex items-center justify-center gap-2"
            onclick="closeFavoritePopup()"
        >
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>
    </div>
</div>

<script>
function showUserPopup(e) {
    e.preventDefault();
    const modal = document.getElementById('popup-user');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeUserPopup() {
    const modal = document.getElementById('popup-user');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function showFavoritePopup(e) {
    e.preventDefault();
    const modal = document.getElementById('popup-favorite');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeFavoritePopup() {
    const modal = document.getElementById('popup-favorite');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
