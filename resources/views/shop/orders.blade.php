<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if($orders->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <p class="text-gray-500 text-lg mb-4">Belum ada pesanan.</p>
                    <a href="{{ route('shop.catalog') }}" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition">
                        Mulai Belanja
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="font-semibold text-gray-800">#{{ $order->order_number }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold text-[#c9a96e]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                    <br>
                                    <span class="inline-block px-3 py-1 rounded text-xs font-semibold
                                        @if($order->status === 'delivered') bg-green-100 text-green-800
                                        @elseif($order->status === 'paid') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t pt-4">
                                @foreach($order->items as $item)
                                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                                        <span>{{ $item->product?->name ?? 'Produk' }} x{{ $item->quantity }}</span>
                                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                                <div class="mt-4">
                                    <a href="{{ route('shop.pay', $order) }}" class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-900 transition">
                                        Bayar Sekarang
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


