<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Inisialisasi konfigurasi Midtrans melalui constructor.
     */
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Menangani proses pembuatan pesanan dan mendapatkan Snap Token.
     */
    public function checkout(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $totalPrice = 0;
        $productNames = "";

        // SKENARIO A: Checkout dari Keranjang
        if ($request->has('from_cart')) {
            $cartItems = $user->carts()->with('product')->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('catalog')->with('error', 'Keranjang Anda kosong.');
            }

            $totalPrice = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
            $productNames = "Pembelian Keranjang (" . $cartItems->count() . " produk)";
        }
        // SKENARIO B: Beli Langsung dari Katalog
        else {
            $totalPrice = $request->price;
            $productNames = "Pembelian Produk " . $request->product_name;
        }

        // 1. Buat Order di Database
        $order = Order::create([
            'number' => 'INV-' . time(),
            'total_price' => $totalPrice,
            'status' => 'unpaid',
            'user_id' => $user->id
        ]);

        // 2. Parameter untuk Midtrans Snap
        $params = [
            'transaction_details' => [
                'order_id' => $order->number,
                'gross_amount' => (int) $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'item_details' => [
                [
                    'id' => $order->number,
                    'price' => (int) $order->total_price,
                    'quantity' => 1,
                    'name' => substr($productNames, 0, 50), // Limit 50 karakter sesuai aturan Midtrans
                ]
            ],
            'callbacks' => [
                'finish' => route('payment.success'), // Ini akan mengarahkan ke /pembayaran-sukses?order_id=INV-xxx
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return view('checkout', compact('order', 'snapToken'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ambil order_id dari URL (Midtrans mengirim ini via GET)
        $orderId = $request->get('order_id');

        if ($orderId) {
            $order = Order::where('number', $orderId)->first();
            if ($order) {
                // Kita bisa paksa status menjadi paid di sini
                // karena user hanya sampai ke route ini jika proses di Snap selesai
                $order->update(['status' => 'paid']);
            }
        }

        $user->carts()->delete();
        return view('success', compact('order'));
    }

    // --- FITUR KERANJANG ---

    public function indexCart()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $cartItems = $user->carts()->with('product')->get();
        return view('cart', compact('cartItems'));
    }

    public function addToCart($id)
    {
        $cartItem = Auth::user()->carts()->where('product_id', $id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Auth::user()->carts()->create([
                'product_id' => $id,
                'quantity' => 1
            ]);
        }
        return redirect()->back()->with('success', 'Produk berhasil ditambah ke keranjang!');
    }

    public function removeFromCart($id)
    {
        Auth::user()->carts()->where('id', $id)->delete();
        return redirect()->back()->with('info', 'Produk dihapus dari keranjang.');
    }

    // --- CALLBACK MIDTRANS ---

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.serverKey');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $order = Order::where('number', $request->order_id)->first();

                if ($order) {
                    $order->update(['status' => 'paid']);

                    // Kosongkan keranjang berdasarkan user_id yang punya order ini
                    $user = User::find($order->user_id);
                    if ($user) {
                        $user->carts()->delete();
                    }
                }
            }
        }
        return response()->json(['message' => 'Callback processed']);
    }
}
