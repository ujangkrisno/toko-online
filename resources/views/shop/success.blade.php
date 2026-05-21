<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan Berhasil</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <div class="text-6xl mb-4">&#10004;&#65039;</div>
                <h3 class="text-2xl font-bold text-green-600 mb-2">Pesanan Berhasil Dibuat!</h3>
                <p class="text-gray-600 mb-6">
                    Pesanan #{{ $order->order_number }} sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </p>

                @if($order->payment_status === 'paid')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <p class="text-green-700 font-semibold">Pembayaran telah diterima!</p>
                    </div>
                @else
                    <p class="text-gray-500 mb-4">Silakan selesaikan pembayaran Anda.</p>
                    <a href="{{ route('shop.pay', $order) }}" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition font-semibold">
                        Lanjutkan Pembayaran
                    </a>
                @endif

                <div class="mt-6">
                    <a href="{{ route('shop.catalog') }}" class="text-[#c9a96e] hover:underline">Lanjut Belanja</a>
                    @auth
                        <span class="mx-2 text-gray-300">|</span>
                        <a href="{{ route('shop.orders') }}" class="text-[#c9a96e] hover:underline">Lihat Pesanan Saya</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


