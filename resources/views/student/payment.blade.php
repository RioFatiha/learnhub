@extends('layouts.student')

@section('title', 'Pembayaran QRIS - ' . $order->order_number)
@section('header_title', 'Instruksi Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] text-center">
        <!-- Order Header -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F0F7FF] border border-[#D6EAFF] text-xs font-semibold text-[#161619] mb-4">
            <span>Nomor Pesanan:</span>
            <span class="text-[#001623] font-mono">{{ $order->order_number }}</span>
        </div>

        <h2 class="text-2xl font-bold font-heading text-[#001623]">
            Pembayaran Simulasi QRIS
        </h2>
        <p class="text-xs sm:text-sm text-[#333438] mt-1 max-w-md mx-auto">
            Scan kode QR di bawah ini menggunakan aplikasi e-wallet simulasi atau langsung konfirmasi pembayaran.
        </p>

        <!-- Amount Box (Solid style) -->
        <div class="my-6 p-4 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] max-w-sm mx-auto">
            <span class="text-xs text-[#333438] block font-medium">Total Tagihan:</span>
            <span class="text-3xl font-extrabold font-heading text-[#007CB1] mt-1 block">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>

        <!-- QRIS Simulation Image -->
        <div class="p-4 bg-white rounded-2xl max-w-xs mx-auto shadow-lg border border-[#D6EAFF]">
            <img src="{{ asset('images/qris-simulation.png') }}" alt="QRIS Simulasi" class="w-full h-auto rounded-lg">
            <p class="text-[11px] text-[#161619] font-semibold mt-2">QRIS PEMBAYARAN JAGOAN IT</p>
        </div>

        <!-- Simulation Notice -->
        <div class="mt-6 p-4 rounded-xl bg-[#D6EAFF] border border-[#7EC7FF] text-[#00577E] text-xs text-left">
            <p class="font-bold">Panduan Pembayaran:</p>
            <ol class="list-decimal list-inside space-y-1 mt-1 text-[#00577E]">
                <li>Scan kode QR di atas atau lakukan transfer sesuai nominal tagihan.</li>
                <li>Unggah <strong>foto bukti transaksi</strong> melalui formulir di bawah ini.</li>
                <li>Klik tombol <strong>"Saya Sudah Membayar"</strong> untuk mengirim konfirmasi verifikasi ke admin.</li>
            </ol>
        </div>

        <!-- Payment Status / Confirmation Form -->
        @php
            $payment = $order->payment;
        @endphp

        @if($payment && $payment->status === 'approved')
            <div class="mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold">
                Pembayaran telah disetujui! Akses kursus telah aktif.
            </div>
            <div class="mt-4">
                <a href="{{ route('student.courses') }}" class="btn-primary text-sm px-6 py-2.5">
                    Buka Kursus Saya
                </a>
            </div>
        @else
            @if($order->status === 'waiting_verification' && $payment && $payment->proof_image)
                <div class="mt-6 p-4 rounded-xl bg-[#F0F7FF] border border-[#7EC7FF]/60 text-left space-y-3">
                    <p class="text-xs font-semibold text-[#00577E]">
                        Bukti pembayaran telah dikirim dan sedang menunggu verifikasi admin. Anda dapat mengunggah ulang jika ingin memperbarui bukti transaksi.
                    </p>
                    @if(str_ends_with(strtolower($payment->proof_image), '.pdf'))
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#F0F7FF] border border-[#D6EAFF] text-xs text-[#001623] hover:bg-[#EBEBED]">
                            Lihat Bukti Transaksi (PDF) ↗
                        </a>
                    @else
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="block max-w-xs">
                            <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti Pembayaran" class="rounded-xl border border-[#D6EAFF] max-h-48 object-contain">
                        </a>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('student.orders.confirm', $order) }}" enctype="multipart/form-data" class="mt-6 space-y-4 text-left">
                @csrf

                <div>
                    <label for="proof_image" class="block text-xs font-semibold text-[#161619] mb-1.5">
                        Upload Bukti Pembayaran (Foto) <span class="text-rose-600">*</span>
                    </label>
                    <input type="file" name="proof_image" id="proof_image" accept="image/jpeg,image/png,image/jpg,image/webp" required
                        class="w-full text-xs text-[#161619] bg-white border border-[#D6EAFF] rounded-xl p-2 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-600 file:text-white file:font-semibold file:cursor-pointer hover:file:bg-primary-500">
                    <p class="text-[11px] text-[#333438] mt-1">Format didukung: Foto JPG, JPEG, PNG, atau WEBP (Maksimal 5MB).</p>
                    @error('proof_image')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <div id="proof-preview-wrapper" class="hidden mt-3 p-3 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF]">
                        <p class="text-[11px] text-[#333438] mb-2">Pratinjau Foto Bukti Pembayaran:</p>
                        <img id="proof-preview-img" src="" alt="Preview Bukti" class="hidden max-h-48 rounded-lg border border-[#D6EAFF] object-contain">
                        <p id="proof-preview-file" class="hidden text-xs text-[#00577E] font-semibold"></p>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-[#161619] mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea name="notes" id="notes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#D6EAFF] text-[#001623] placeholder-[#53555B] text-xs focus:outline-none focus:border-primary-500" placeholder="Contoh: Sudah dibayar via simulasi BCA / GoPay">{{ old('notes', $payment?->notes) }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="submit" class="btn-primary text-xs sm:text-sm px-6 py-2.5 w-full sm:w-auto">
                        Saya Sudah Membayar
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('proof_image');
    const previewWrapper = document.getElementById('proof-preview-wrapper');
    const previewImg = document.getElementById('proof-preview-img');
    const previewFile = document.getElementById('proof-preview-file');

    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) {
                previewWrapper.classList.add('hidden');
                return;
            }

            previewWrapper.classList.remove('hidden');
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('hidden');
                    previewFile.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.classList.add('hidden');
                previewFile.textContent = 'File dipilih: ' + file.name;
                previewFile.classList.remove('hidden');
            }
        });
    }
});
</script>
@endpush
@endsection
