<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    /**
     * Display list of certificates earned by the student.
     */
    public function index(): View
    {
        $certificates = Certificate::whereHas('enrollment', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->where('status', 'issued')
        ->with(['enrollment.course'])
        ->latest('issued_at')
        ->paginate(10);

        return view('student.certificates.index', compact('certificates'));
    }

    /**
     * Download the certificate PDF file.
     */
    public function download(Certificate $certificate): StreamedResponse
    {
        // Check ownership
        if ($certificate->enrollment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($certificate->status !== 'issued') {
            abort(404, 'Sertifikat tidak aktif.');
        }

        if (!Storage::disk('public')->exists($certificate->file_path)) {
            abort(404, 'File sertifikat tidak ditemukan di server.');
        }

        $filename = 'Sertifikat_' . $certificate->certificate_number . '.pdf';

        return Storage::disk('public')->download($certificate->file_path, $filename);
    }
}
