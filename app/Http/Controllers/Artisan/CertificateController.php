<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StoreCertificateRequest;
use App\Http\Requests\Artisan\UpdateCertificateRequest;
use App\Models\Certificate;
use App\Models\Workshop;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $workshop = $this->workshop($request);

        return view('artisan.certificates.index', [
            'certificates' => $workshop->certificates()->latest('issued_on')->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->workshop($request);

        return view('artisan.certificates.create');
    }

    public function store(StoreCertificateRequest $request, ImageService $images): RedirectResponse
    {
        $workshop = $this->workshop($request);
        $data = $request->safe()->except('file');
        $data['file_path'] = $this->storeFile($request->file('file'), $workshop, $images);
        $workshop->certificates()->create($data);

        return to_route('artisan.certificates.index')->with('success', 'Đã thêm chứng nhận.');
    }

    public function show(Request $request, Certificate $certificate): View
    {
        $this->authorizeOwner($request, $certificate);

        return view('artisan.certificates.show', compact('certificate'));
    }

    public function edit(Request $request, Certificate $certificate): View
    {
        $this->authorizeOwner($request, $certificate);

        return view('artisan.certificates.edit', compact('certificate'));
    }

    public function update(
        UpdateCertificateRequest $request,
        Certificate $certificate,
        ImageService $images,
    ): RedirectResponse {
        $workshop = $this->authorizeOwner($request, $certificate);
        $data = $request->safe()->except('file');

        if ($request->hasFile('file')) {
            $oldPath = $certificate->file_path;
            $data['file_path'] = $this->storeFile($request->file('file'), $workshop, $images);
            Storage::disk('public')->delete($oldPath);
        }

        $certificate->update($data);

        return to_route('artisan.certificates.index')->with('success', 'Đã cập nhật chứng nhận.');
    }

    public function destroy(Request $request, Certificate $certificate): RedirectResponse
    {
        $this->authorizeOwner($request, $certificate);
        Storage::disk('public')->delete($certificate->file_path);
        $certificate->delete();

        return to_route('artisan.certificates.index')->with('success', 'Đã xóa chứng nhận.');
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }

    private function authorizeOwner(Request $request, Certificate $certificate): Workshop
    {
        $workshop = $this->workshop($request);
        abort_unless($certificate->workshop_id === $workshop->id, 403);

        return $workshop;
    }

    private function storeFile(UploadedFile $file, Workshop $workshop, ImageService $images): string
    {
        if ($file->getMimeType() !== 'application/pdf') {
            return $images->storeDocumentImage($file, 'certificates', $workshop->id);
        }

        return $file->storeAs(
            "uploads/certificates/{$workshop->id}",
            Str::uuid().'.pdf',
            'public',
        );
    }
}
