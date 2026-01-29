<nav class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 flex justify-around py-2 text-sm text-gray-600 md:hidden z-40">
    <a href="{{ route('home') }}" class="flex flex-col items-center {{ request()->routeIs('home') ? 'text-emerald-600' : '' }}">
        <i class="fa-solid fa-house text-lg"></i>
        <span class="text-xs mt-1">Home</span>
    </a>

    <a href="#" class="flex flex-col items-center" onclick="showCategoriesModal(event)">
        <i class="fa-solid fa-layer-group text-lg"></i>
        <span class="text-xs mt-1">Kategori</span>
    </a>

    <a href="#" class="flex flex-col items-center" onclick="showFavoritePopupMobile(event)">
        <i class="fa-regular fa-heart text-lg"></i>
        <span class="text-xs mt-1">Favorit</span>
    </a>

    <a href="#" class="flex flex-col items-center" onclick="showUserPopupMobile(event)">
        <i class="fa-regular fa-user text-lg"></i>
        <span class="text-xs mt-1">Akun</span>
    </a>
</nav>

<!-- Categories Modal (Mobile) -->
<div id="categories-modal" class="fixed inset-0 bg-black bg-opacity-60 items-end justify-center z-50 hidden">
    <div class="bg-white rounded-t-3xl shadow-2xl w-full max-h-[80vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Kategori</h2>
            <button onclick="closeCategoriesModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>
        <div class="p-6">
            @foreach(\App\Models\Category::active()->with('activeSubcategories')->orderBy('order')->get() as $category)
            <div class="mb-6">
                <a href="{{ route('categories.show', $category->slug) }}" class="text-lg font-semibold text-gray-800 hover:text-emerald-600 flex items-center mb-3">
                    <i class="{{ $category->icon }} mr-2"></i>
                    {{ $category->name }}
                </a>
                <div class="grid grid-cols-2 gap-2 ml-6">
                    @foreach($category->activeSubcategories as $subcategory)
                    <a href="{{ route('subcategories.show', [$category->slug, $subcategory->slug]) }}" class="text-sm text-gray-600 hover:text-emerald-600 py-2">
                        {{ $subcategory->name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Popup Favorite (Mobile) -->
<div id="popup-favorite-mobile" class="fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-11/12 max-w-md p-6">
        <h2 class="text-2xl font-extrabold text-emerald-600 mb-4 text-center">💖 Favorit</h2>
        <p class="text-gray-700 text-center text-sm sm:text-base">
            You're my favorite, Ana. I swear to God 💌
        </p>
        <button
            class="mt-6 w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:from-emerald-600 hover:to-emerald-700 transition-all flex items-center justify-center gap-2"
            onclick="closeFavoritePopupMobile()"
        >
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>
    </div>
</div>

<!-- Popup User (Mobile) -->
<div id="popup-user-mobile" class="fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-11/12 max-w-md p-6">
        <h2 class="text-2xl font-extrabold text-emerald-600 mb-4 text-center">👤 Akun</h2>
        <p class="text-gray-700 text-center text-sm sm:text-base">
            HAHA BELUM PUNYA AKUN GAES 😅
        </p>
        <button
            class="mt-6 w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:from-emerald-600 hover:to-emerald-700 transition-all flex items-center justify-center gap-2"
            onclick="closeUserPopupMobile()"
        >
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>
    </div>
</div>

<script>
function showCategoriesModal(e) {
    e.preventDefault();
    const modal = document.getElementById('categories-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex'); // Tambahkan ini
}

function closeCategoriesModal() {
    const modal = document.getElementById('categories-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex'); // Tambahkan ini
}

function showFavoritePopupMobile(e) {
    e.preventDefault();
    const modal = document.getElementById('popup-favorite-mobile');
    modal.classList.remove('hidden');
    modal.classList.add('flex'); // Tambahkan ini
}

function closeFavoritePopupMobile() {
    const modal = document.getElementById('popup-favorite-mobile');
    modal.classList.add('hidden');
    modal.classList.remove('flex'); // Tambahkan ini
}

function showUserPopupMobile(e) {
    e.preventDefault();
    const modal = document.getElementById('popup-user-mobile');
    modal.classList.remove('hidden');
    modal.classList.add('flex'); // Tambahkan ini
}

function closeUserPopupMobile() {
    const modal = document.getElementById('popup-user-mobile');
    modal.classList.add('hidden');
    modal.classList.remove('flex'); // Tambahkan ini
}
</script>

<!-- Add padding bottom to prevent content being hidden by bottom nav -->
<style>
    body {
        padding-bottom: 70px;
    }
    @media (min-width: 768px) {
        body {
            padding-bottom: 0;
        }
    }
</style>
