<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Keranjang Belanja</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <p class="text-gray-500 text-lg mb-4">Keranjang belanja kosong.</p>
                    <a href="{{ route('shop.catalog') }}" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition">
                        Mulai Belanja
                    </a>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-4">Produk</th>
                                <th class="text-center p-4">Jumlah</th>
                                <th class="text-right p-4">Subtotal</th>
                                <th class="p-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr class="border-t">
                                    <td class="p-4 flex items-center gap-4">
                                        <img src="{{ $item->product?->image ? asset('storage/' . $item->product->image) : 'https://placehold.co/60x60' }}"
                                             class="w-16 h-16 object-cover rounded">
                                        <div>
                                            <a href="{{ route('shop.product', $item->product) }}" class="font-medium text-gray-800 hover:text-[#c9a96e]">
                                                {{ $item->product?->name ?? 'Produk telah dihapus' }}
                                            </a>
                                            <p class="text-sm text-gray-500">Rp {{ number_format($item->product?->price ?? 0, 0, ',', '.') }}</p>
                                        </div>
                                    </td>
                                    <td class="p-4 text-center">
                                        <form action="{{ route('shop.cart.update', $item) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ $item->product?->stock ?? 999 }}"
                                                   class="w-16 text-center rounded border-gray-300 text-sm"
                                                   onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="p-4 text-right font-medium">
                                        Rp {{ number_format(($item->product?->price ?? 0) * $item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-center">
                                        <form action="{{ route('shop.cart.remove', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">&times;</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 bg-white rounded-lg shadow-sm p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-lg font-semibold">Total: <span class="text-[#c9a96e] text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span></p>
                        </div>
                        <div class="flex gap-4">
                            <a href="{{ route('shop.catalog') }}" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                Lanjut Belanja
                            </a>
                            <a href="{{ route('shop.checkout') }}" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition font-semibold">
                                Checkout
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


