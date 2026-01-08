<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Display checkout page
     */
    public function index()
    {
        // Assume cart is stored in session
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang belanja kosong.');
        }

        $cartItems = [];
        $totalAmount = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            
            if ($product && $product->isAvailable()) {
                $subtotal = $product->price * $quantity;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
                $totalAmount += $subtotal;
            }
        }

        return view('checkout.index', compact('cartItems', 'totalAmount'));
    }

    /**
     * Process checkout and create order
     */
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:transfer_bca,dana,qris',
            'shipping_address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'total_amount' => 0, // Will calculate below
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'notes' => $request->notes,
            ]);

            $totalAmount = 0;

            // Create order items
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);

                if (!$product || !$product->isAvailable()) {
                    throw new \Exception("Produk tidak tersedia: {$productId}");
                }

                if ($product->stock < $quantity) {
                    throw new \Exception("Stok tidak cukup untuk: {$product->name}");
                }

                $subtotal = $product->price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // Reduce stock
                $product->decrement('stock', $quantity);

                $totalAmount += $subtotal;
            }

            // Update order total
            $order->total_amount = $totalAmount;
            $order->save();

            // Upload proof of payment
            $proofPath = $request->file('proof_image')->store('payments', 'public');

            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'proof_image' => $proofPath,
                'amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // Clear cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('order.success', $order)
                           ->with('success', 'Pesanan berhasil dibuat. Menunggu verifikasi pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
