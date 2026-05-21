<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function catalog(Request $request)
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $products = Product::active()
            ->when($request->category, fn($q, $slug) => $q->whereHas('category', fn($q) => $q->where('slug', $slug)))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->paginate(12);

        return view('shop.catalog', compact('categories', 'products'));
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('shop.product', compact('product'));
    }

    public function cart()
    {
        $cartItems = Cart::where(function ($q) {
            $q->where('session_id', session()->getId());
            if (auth()->check()) $q->orWhere('user_id', auth()->id());
        })->with('product')->get();

        $total = $cartItems->sum(fn($item) => $item->product?->price * $item->quantity ?? 0);
        return view('shop.cart', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:' . $product->stock]);

        $cart = Cart::where('product_id', $product->id)
            ->where(function ($q) {
                $q->where('session_id', session()->getId());
                if (auth()->check()) $q->orWhere('user_id', auth()->id());
            })->first();

        if ($cart) {
            $cart->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('shop.cart')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:0|max:' . ($cart->product?->stock ?? 999)]);

        if ($request->quantity <= 0) {
            $cart->delete();
        } else {
            $cart->update(['quantity' => $request->quantity]);
        }

        return redirect()->route('shop.cart')->with('success', 'Keranjang diperbarui!');
    }

    public function removeFromCart(Cart $cart)
    {
        $cart->delete();
        return redirect()->route('shop.cart')->with('success', 'Produk dihapus dari keranjang!');
    }

    public function checkout()
    {
        $cartItems = Cart::where(function ($q) {
            $q->where('session_id', session()->getId());
            if (auth()->check()) $q->orWhere('user_id', auth()->id());
        })->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.cart')->with('error', 'Keranjang belanja kosong!');
        }

        $total = $cartItems->sum(fn($item) => ($item->product?->price ?? 0) * $item->quantity);
        return view('shop.checkout', compact('cartItems', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cartItems = Cart::where(function ($q) {
            $q->where('session_id', session()->getId());
            if (auth()->check()) $q->orWhere('user_id', auth()->id());
        })->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang kosong!');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $total = $cartItems->sum(fn($item) => ($item->product?->price ?? 0) * $item->quantity);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'total_amount' => $total,
                'payment_status' => 'unpaid',
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'],
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                if (!$item->product || $item->product->stock < $item->quantity) {
                    throw new \Exception("Stok {$item->product?->name} tidak mencukupi!");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'subtotal' => $item->product->price * $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            // Hapus cart
            Cart::where(function ($q) {
                $q->where('session_id', session()->getId());
                if (auth()->check()) $q->orWhere('user_id', auth()->id());
            })->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }

        // Redirect ke Midtrans payment page
        return redirect()->route('shop.pay', $order);
    }

    public function pay(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->route('shop.success', $order);
        }
        return view('shop.payment', compact('order'));
    }

    public function orderSuccess(Order $order)
    {
        return view('shop.success', compact('order'));
    }
}
