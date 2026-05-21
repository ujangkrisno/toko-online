<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransController extends Controller
{
    public function getSnapToken(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return response()->json(['error' => 'Order sudah dibayar'], 400);
        }

        $serverKey = config('midtrans.server_key');
        $isPlaceholder = str_contains($serverKey, 'your-server-key');

        if ($isPlaceholder) {
            $order->update([
                'snap_token' => 'dev-' . $order->order_number . '-' . Str::random(16),
                'payment_status' => 'paid',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            return response()->json(['snap_token' => $order->snap_token, 'mode' => 'development']);
        }

        \Midtrans\Config::$serverKey = $serverKey;
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],
            'item_details' => $order->items->map(fn($item) => [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => $item->product?->name ?? 'Produk #' . $item->product_id,
            ])->toArray(),
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function notificationHandler(Request $request)
    {
        Log::info('Midtrans Notification:', $request->all());

        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            Log::error('Midtrans Notification parse error: ' . $e->getMessage());
            return response('OK', 200);
        }

        $transactionStatus = $notif->transaction_status;
        $paymentType = $notif->payment_type;
        $orderId = $notif->order_id;
        $fraudStatus = $notif->fraud_status;
        $grossAmount = $notif->gross_amount;

        $order = Order::where('order_number', $orderId)->first();
        if (!$order) {
            Log::warning("Order not found: {$orderId}");
            return response('OK', 200);
        }

        // Save payment record
        $payment = Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'transaction_id' => $notif->transaction_id,
                'payment_method' => $paymentType,
                'gross_amount' => $grossAmount,
                'status' => $transactionStatus,
                'payment_channel' => $notif->payment_type,
                'payment_details' => $request->all(),
            ]
        );

        $statusMap = [
            'capture' => ['success' => 'paid', 'challenge' => 'pending', 'deny' => 'failed', 'accept' => 'paid'],
            'settlement' => 'paid',
            'pending' => 'pending',
            'deny' => 'failed',
            'expire' => 'failed',
            'cancel' => 'failed',
        ];

        if ($transactionStatus === 'capture') {
            $newStatus = $statusMap['capture'][$fraudStatus] ?? 'pending';
        } else {
            $newStatus = $statusMap[$transactionStatus] ?? 'pending';
        }

        if ($newStatus === 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        } elseif (in_array($newStatus, ['failed', 'expire', 'cancel'])) {
            $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
            // Restore stock
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
        } else {
            $order->update(['payment_status' => 'pending']);
        }

        return response('OK', 200);
    }
}
