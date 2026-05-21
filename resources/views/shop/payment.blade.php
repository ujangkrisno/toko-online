<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <h3 class="text-lg font-semibold mb-2">Pesanan #{{ $order->order_number }}</h3>
                <p class="text-3xl font-bold text-[#c9a96e] mb-6">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <p class="text-gray-600 mb-8">Silakan pilih metode pembayaran di bawah:</p>

                <div id="midtrans-snap-container"></div>

                <button id="pay-button" class="bg-gray-800 text-white px-8 py-3 rounded-lg hover:bg-gray-900 transition font-semibold">
                    Pilih Pembayaran
                </button>

                <div class="mt-6">
                    <a href="{{ route('shop.catalog') }}" class="text-gray-500 hover:text-[#c9a96e]">Kembali ke Katalog</a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').onclick = function() {
            fetch('{{ route('api.midtrans.snap', $order) }}')
                .then(res => res.json())
                .then(data => {
                    if (data.mode === 'development') {
                        window.location.href = '{{ route('shop.success', $order) }}';
                        return;
                    }
                    if (data.snap_token) {
                        snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                window.location.href = '{{ route('shop.success', $order) }}';
                            },
                            onPending: function(result) {
                                alert('Pembayaran sedang diproses. Silakan cek status pesanan.');
                                window.location.href = '{{ route('shop.orders') }}';
                            },
                            onError: function(result) {
                                alert('Pembayaran gagal! Silakan coba lagi.');
                                window.location.reload();
                            },
                            onClose: function() {
                                alert('Anda menutup popup pembayaran. Silakan lanjutkan jika sudah membayar.');
                            }
                        });
                    } else if (data.error && data.error.includes('sudah dibayar')) {
                        window.location.href = '{{ route('shop.success', $order) }}';
                    } else {
                        alert('Gagal: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(err => {
                    alert('Gagal terhubung ke server pembayaran.');
                    console.error(err);
                });
        };
    </script>
    @endpush
</x-app-layout>


