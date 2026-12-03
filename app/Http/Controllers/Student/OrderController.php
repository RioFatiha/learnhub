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
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'proof_image.required' => 'Foto bukti pembayaran wajib diunggah.',
            'proof_image.image' => 'Bukti pembayaran harus berupa foto/gambar yang valid.',
            'proof_image.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran foto bukti pembayaran maksimal 5MB.',
        ]);

        $payment = $order->payment;
        if ($payment) {
            $paymentData = [
                'paid_at' => now(),
                'notes' => $request->input('notes'),
            ];

            if ($request->hasFile('proof_image')) {
                $paymentData['proof_image'] = $request->file('proof_image')->store('payment-proofs', 'public');
            }

            $payment->update($paymentData);
        }

        $order->update(['status' => 'waiting_verification']);

        return redirect()->route('student.orders.payment', $order)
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
