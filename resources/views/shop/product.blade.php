<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $product->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Image -->
                <div>
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x500?text=No+Image' }}"
                         alt="{{ $product->name }}"
                         class="w-full rounded-lg shadow-sm">
                    @if($product->images)
                        <div class="grid grid-cols-4 gap-2 mt-4">
                            @foreach($product->images as $img)
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-20 object-cover rounded cursor-pointer">
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Details -->
                <div>
                    <p class="text-sm text-[#c9a96e] mb-2">{{ $product->category?->name }}</p>
                    <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                    <p class="text-3xl font-bold text-[#c9a96e] mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <div class="prose max-w-none mb-6">
                        {!! $product->description !!}
                    </div>

                    <div class="mb-6">
                        <span class="text-sm text-gray-600">Stok: <strong>{{ $product->stock }}</strong></span>
                    </div>

                    @if($product->stock > 0)
                        <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="flex items-center gap-4">
                            @csrf
                            <div>
                                <label for="quantity" class="text-sm text-gray-600">Jumlah:</label>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-20 rounded border-gray-300">
                            </div>
                            <button type="submit" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition font-semibold">
                                Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <p class="text-red-500 font-semibold">Stok Habis</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


