<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.course', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->paginate(10);

        return view('admin.transactions.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.course', 'payment.verifier']);
        return view('admin.transactions.show', compact('order'));
    }

    public function approve(Request $request, Order $order)
    {
        $admin = Auth::user();

        DB::transaction(function () use ($order, $admin) {
            // Update order
            $order->update(['status' => 'approved']);

            // Update payment
            if ($order->payment) {
                $order->payment->update([
                    'status' => 'approved',
                    'verified_by' => $admin->id,
                    'paid_at' => $order->payment->paid_at ?? now(),
                ]);
            }

            // Create enrollment for each order item idempotently
            foreach ($order->orderItems as $item) {
                Enrollment::firstOrCreate(
                    [
                        'user_id' => $order->user_id,
                        'course_id' => $item->course_id,
                    ],
                    [
                        'order_item_id' => $item->id,
                        'enrolled_at' => now(),
                    ]
                );
            }
        });

        return back()->with('success', 'Transaksi berhasil disetujui. Akses kursus telah diberikan kepada siswa.');
    }

    public function reject(Request $request, Order $order)
    {
        $admin = Auth::user();

        DB::transaction(function () use ($order, $admin) {
            $order->update(['status' => 'rejected']);

            if ($order->payment) {
                $order->payment->update([
                    'status' => 'rejected',
                    'verified_by' => $admin->id,
                ]);
            }
        });

        return back()->with('success', 'Transaksi telah ditolak.');
    }
}
