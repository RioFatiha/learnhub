<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $certificates = Certificate::with(['enrollment.user', 'enrollment.course', 'issuer'])
            ->latest('issued_at')
            ->paginate(10);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        // Get enrollments that don't have a certificate yet
        $enrollments = Enrollment::whereDoesntHave('certificate')
            ->with(['user', 'course'])
            ->latest('enrolled_at')
            ->get();

        $suggestedNumber = 'CERT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        return view('admin.certificates.create', compact('enrollments', 'suggestedNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id|unique:certificates,enrollment_id',
            'certificate_number' => 'required|string|max:50|unique:certificates,certificate_number',
            'certificate_file' => 'required|file|mimes:pdf|max:5120',
        ], [
            'enrollment_id.required' => 'Pilih siswa dan kursus yang memenuhi syarat.',
            'enrollment_id.unique' => 'Siswa sudah memiliki sertifikat untuk kursus ini.',
            'certificate_number.required' => 'Nomor sertifikat wajib diisi.',
            'certificate_number.unique' => 'Nomor sertifikat sudah digunakan.',
            'certificate_file.required' => 'File sertifikat PDF wajib diunggah.',
            'certificate_file.mimes' => 'Format file sertifikat harus berupa PDF.',
            'certificate_file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $path = $request->file('certificate_file')->store('certificates', 'public');

        Certificate::create([
            'enrollment_id' => $validated['enrollment_id'],
            'certificate_number' => $validated['certificate_number'],
            'file_path' => $path,
            'issued_by' => Auth::id(),
            'issued_at' => now(),
            'status' => 'issued',
        ]);

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil diterbitkan.');
    }

    public function toggleStatus(Certificate $certificate)
    {
        $newStatus = ($certificate->status === 'issued') ? 'revoked' : 'issued';
        $certificate->update(['status' => $newStatus]);

        $statusText = ($newStatus === 'issued') ? 'diaktifkan kembali' : 'dicabut';
        return back()->with('success', "Status sertifikat berhasil {$statusText}.");
    }

    public function destroy(Certificate $certificate)
    {
        if (Storage::disk('public')->exists($certificate->file_path)) {
            Storage::disk('public')->delete($certificate->file_path);
        }

        $certificate->delete();
        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil dihapus.');
    }
}
