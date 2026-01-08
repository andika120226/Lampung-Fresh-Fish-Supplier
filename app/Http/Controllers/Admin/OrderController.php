<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Finance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Display pending orders awaiting payment verification
     */
    public function index()
    {
        $orders = Order::with(['user', 'payment', 'items.product'])
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display order details
     */
    public function show(Order $order)
    {
        $order->load(['user', 'payment', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Verify payment and mark order as paid
     */
    public function verifyPayment(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'admin_note' => 'nullable|string|max:500',
        ]);

        $payment = $order->payment;

        if (!$payment) {
            return back()->with('error', 'Payment record not found.');
        }

        $payment->status = $request->status;
        $payment->admin_note = $request->admin_note;
        $payment->verified_at = now();
        $payment->verified_by = auth()->id();
        $payment->save();

        if ($request->status === 'verified') {
            // Update order status
            $order->status = 'paid';
            $order->save();

            // Create finance record (income)
            Finance::create([
                'type' => 'income',
                'amount' => $order->total_amount,
                'date' => now(),
                'category' => 'order',
                'description' => "Pesanan #{$order->order_number} - {$order->user->name}",
                'order_id' => $order->id,
                'created_by' => auth()->id(),
            ]);

            return back()->with('success', 'Pembayaran berhasil diverifikasi. Income telah ditambahkan.');
        } else {
            // Update order status to cancelled
            $order->status = 'cancelled';
            $order->save();

            return back()->with('success', 'Pembayaran ditolak. Order dibatalkan.');
        }
    }

    /**
     * Update order status (processing, shipped, delivered)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:processing,shipped,delivered',
        ]);

        $order->status = $request->status;
        $order->save();

        $statusText = match ($request->status) {
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
        };

        return back()->with('success', "Status pesanan diubah menjadi: {$statusText}");
    }

    /**
     * Download invoice as PDF
     */
    public function downloadInvoice(Order $order)
    {
        $order->load(['user', 'payment', 'items.product.category']);

        $pdf = Pdf::loadView('invoices.order-invoice', compact('order'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("Invoice-{$order->order_number}.pdf");
    }

    /**
     * Preview invoice in browser
     */
    public function previewInvoice(Order $order)
    {
        $order->load(['user', 'payment', 'items.product.category']);

        return view('invoices.order-invoice', compact('order'));
    }
}
