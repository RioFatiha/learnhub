<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalCertificates = Certificate::count();
        $totalRevenue = Order::where('status', 'approved')->sum('total_amount');
        $pendingPaymentsCount = Order::whereIn('status', ['pending', 'waiting_verification'])->count();

        $recentOrders = Order::with(['user', 'orderItems.course', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        $recentCertificates = Certificate::with(['enrollment.user', 'enrollment.course'])
            ->latest('issued_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalCertificates',
            'totalRevenue',
            'pendingPaymentsCount',
            'recentOrders',
            'recentCertificates'
        ));
    }
}
