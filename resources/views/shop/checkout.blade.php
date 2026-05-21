<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Checkout</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <form action="{{ route('shop.checkout.process') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Info -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="font-semibold text-lg mb-4">Data Pemesan</h3>

                        <div class="mb-4">
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()?->name ?? '') }}"
                                   class="w-full rounded border-gray-300" required>
                            @error('customer_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                            <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}"
                                   class="w-full rounded border-gray-300" required>
                            @error('customer_phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->user()?->email ?? '') }}"
                                   class="w-full rounded border-gray-300" required>
                            @error('customer_email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                            <textarea name="shipping_address" id="shipping_address" rows="3"
                                      class="w-full rounded border-gray-300" required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                            <textarea name="notes" id="notes" rows="2" class="w-full rounded border-gray-300">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white rounded-lg shadow-sm p-6 h-fit">
                        <h3 class="font-semibold text-lg mb-4">Ringkasan Pesanan</h3>

                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center py-2 border-b text-sm">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $item->product?->name }}</p>
                                    <p class="text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->product?->price ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <p class="font-medium">Rp {{ number_format(($item->product?->price ?? 0) * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        @endforeach

                        <div class="flex justify-between items-center pt-4 mt-2">
                            <span class="font-semibold text-lg">Total</span>
                            <span class="font-bold text-xl text-[#c9a96e]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="w-full bg-gray-800 text-white py-3 rounded-lg hover:bg-gray-900 transition font-semibold mt-6">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


