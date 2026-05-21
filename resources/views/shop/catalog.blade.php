<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Produk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar Kategori -->
                <div class="bg-white rounded-lg shadow-sm p-6 h-fit">
                    <h3 class="font-semibold text-lg mb-4">Kategori</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('shop.catalog') }}" class="text-gray-600 hover:text-[#c9a96e] {{ !request('category') ? 'font-bold text-[#c9a96e]' : '' }}">
                                Semua Produk
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('shop.catalog', ['category' => $category->slug]) }}"
                                   class="text-gray-600 hover:text-[#c9a96e] {{ request('category') === $category->slug ? 'font-bold text-[#c9a96e]' : '' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Product Grid -->
                <div class="lg:col-span-3">
                    @if(request('search'))
                        <p class="mb-4 text-gray-600">Hasil pencarian: "{{ request('search') }}"</p>
                    @endif

                    @if($products->count() === 0)
                        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                            <p class="text-gray-500 text-lg">Belum ada produk tersedia.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            @foreach($products as $product)
                                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                                    <a href="{{ route('shop.product', $product) }}">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x300?text=No+Image' }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-48 object-cover">
                                    </a>
                                    <div class="p-4">
                                        <p class="text-xs text-[#c9a96e] mb-1">{{ $product->category?->name }}</p>
                                        <a href="{{ route('shop.product', $product) }}">
                                            <h3 class="font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                                        </a>
                                        <div class="flex items-center justify-between">
                                            <span class="text-lg font-bold text-[#c9a96e]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="bg-gray-800 text-white px-3 py-1.5 rounded text-sm hover:bg-gray-900 transition">
                                                    + Keranjang
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


