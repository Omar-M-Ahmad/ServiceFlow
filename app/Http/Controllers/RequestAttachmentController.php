<?php

namespace App\Http\Controllers;

use App\Models\RequestAttachment;
use App\Models\ServiceRequest;
use App\Services\ServiceRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RequestAttachmentController extends Controller
{
    public function __construct(public ServiceRequestService $serviceRequestService) {}

    public function store(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('uploadAttachment', $serviceRequest);

        $request->validate([
            'attachment' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,csv,txt,png,jpg,jpeg,webp,zip',
            ],
        ]);

        $this->serviceRequestService->storeAttachment(
            $serviceRequest,
            $request->file('attachment'),
            $request->user(),
        );

        return back()->with('success', 'Attachment uploaded.');
    }

    public function download(ServiceRequest $serviceRequest, RequestAttachment $attachment): StreamedResponse
    {
        $this->authorize('view', $serviceRequest);

        abort_unless($attachment->service_request_id === $serviceRequest->id, 404);

        if ($attachment->message?->is_internal) {
            $this->authorize('viewInternalNotes', $serviceRequest);
        }

        abort_unless(Storage::disk($attachment->disk)->exists($attachment->path), 404);

        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->original_name);
    }
}
