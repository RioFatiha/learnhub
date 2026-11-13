<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show simulated QRIS payment page for an order.
     */
    public function payment(Order $order): View|RedirectResponse
    {
        // Must belong to current student
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['orderItems.course', 'payment']);

        return view('student.payment', compact('order'));
    }

    /**
     * Student submits payment confirmation for verification.
     */
    public function confirm(Order $order, Request $request): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $payment = $order->payment;
        if ($payment && $payment->status === 'pending') {
            $payment->update([
                'paid_at' => now(),
                'notes' => $request->input('notes'),
            ]);
        }

        return redirect()->route('student.transactions')
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim! Admin akan memverifikasi dalam waktu maksimal 1x24 jam.');
    }

    /**
     * Show transaction history for the logged-in student.
     */
    public function transactions(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.course', 'payment'])
            ->latest()
            ->paginate(10);

        return view('student.transactions.index', compact('orders'));
    }
}
