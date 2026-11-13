@extends('layouts.student')

@section('title', 'Pembayaran QRIS - ' . $order->order_number)
@section('header_title', 'Instruksi Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800 text-center">
        <!-- Order Header -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-dark-800 border border-dark-700 text-xs font-semibold text-dark-300 mb-4">
            <span>Nomor Pesanan:</span>
            <span class="text-white font-mono">{{ $order->order_number }}</span>
        </div>

        <h2 class="text-2xl font-bold font-heading text-white">
            Pembayaran Simulasi QRIS
        </h2>
        <p class="text-xs sm:text-sm text-dark-400 mt-1 max-w-md mx-auto">
            Scan kode QR di bawah ini menggunakan aplikasi e-wallet simulasi atau langsung konfirmasi pembayaran.
        </p>

        <!-- Amount Box (Solid style) -->
        <div class="my-6 p-4 rounded-xl bg-dark-800 border border-dark-700 max-w-sm mx-auto">
            <span class="text-xs text-dark-400 block font-medium">Total Tagihan:</span>
            <span class="text-3xl font-extrabold font-heading text-primary-400 mt-1 block">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>

        <!-- QRIS Simulation Image -->
        <div class="p-4 bg-white rounded-2xl max-w-xs mx-auto shadow-lg border border-dark-700">
            <img src="{{ asset('images/qris-simulation.png') }}" alt="QRIS Simulasi" class="w-full h-auto rounded-lg">
            <p class="text-[11px] text-gray-600 font-semibold mt-2">QRIS SIMULASI LEARN-HUB</p>
        </div>

        <!-- Simulation Notice -->
        <div class="mt-6 p-4 rounded-xl bg-primary-900 border border-primary-700 text-primary-200 text-xs text-left">
            <p class="font-bold">Panduan Pembayaran Simulasi:</p>
            <ol class="list-decimal list-inside space-y-1 mt-1 text-primary-300">
                <li>Gambar QR di atas adalah simulasi demonstrasi.</li>
                <li>Tidak perlu melakukan transfer dana asli.</li>
                <li>Klik tombol <strong>"Saya Sudah Membayar"</strong> untuk mengirim konfirmasi verifikasi ke admin.</li>
            </ol>
        </div>

        <!-- Payment Status / Confirmation Form -->
        @php
            $payment = $order->payment;
        @endphp

        @if($payment && $payment->status === 'approved')
            <div class="mt-6 p-4 rounded-xl bg-emerald-900 border border-emerald-700 text-emerald-200 text-sm font-semibold">
                Pembayaran telah disetujui! Akses kursus telah aktif.
            </div>
            <div class="mt-4">
                <a href="{{ route('student.courses') }}" class="btn-primary text-sm px-6 py-2.5">
                    Buka Kursus Saya
                </a>
            </div>
        @else
            <form method="POST" action="{{ route('student.orders.confirm', $order) }}" class="mt-6 space-y-4 text-left">
                @csrf
                <div>
                    <label for="notes" class="block text-xs font-semibold text-dark-300 mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea name="notes" id="notes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-dark-800 border border-dark-700 text-white placeholder-dark-500 text-xs focus:outline-none focus:border-primary-500" placeholder="Contoh: Sudah dibayar via simulasi BCA / GoPay"></textarea>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('student.transactions') }}" class="btn-secondary text-xs w-full sm:w-auto text-center">
                        Lihat Riwayat Transaksi
                    </a>

                    <button type="submit" class="btn-primary text-xs sm:text-sm px-6 py-2.5 w-full sm:w-auto">
                        Saya Sudah Membayar
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
