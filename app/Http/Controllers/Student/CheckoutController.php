<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show the checkout summary page for a course.
     */
    public function show(Course $course): View|RedirectResponse
    {
        $user = auth()->user();

        // If already enrolled, go straight to learn
        if ($user->isEnrolledIn($course->id)) {
            return redirect()->route('student.courses.learn', $course)
                ->with('info', 'Anda sudah terdaftar di kursus ini.');
        }

        // Check if there is an existing pending order for this course
        $existingOrder = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereHas('orderItems', fn ($q) => $q->where('course_id', $course->id))
            ->latest()
            ->first();

        if ($existingOrder) {
            return redirect()->route('student.orders.payment', $existingOrder);
        }

        return view('student.checkout', compact('course'));
    }

    /**
     * Create the order and redirect to QRIS payment instructions.
     */
    public function store(Course $course, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->isEnrolledIn($course->id)) {
            return redirect()->route('student.courses.learn', $course);
        }

        $existingOrder = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereHas('orderItems', fn ($q) => $q->where('course_id', $course->id))
            ->latest()
            ->first();

        if ($existingOrder) {
            return redirect()->route('student.orders.payment', $existingOrder);
        }

        $order = DB::transaction(function () use ($user, $course) {
            $newOrder = Order::create([
                'user_id' => $user->id,
                'total_amount' => $course->price,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $newOrder->id,
                'course_id' => $course->id,
                'price' => $course->price,
            ]);

            Payment::create([
                'order_id' => $newOrder->id,
                'payment_method' => 'qris',
                'status' => 'pending',
            ]);

            return $newOrder;
        });

        return redirect()->route('student.orders.payment', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran simulasi QRIS.');
    }
}
