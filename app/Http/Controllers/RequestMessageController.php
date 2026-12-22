<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequestMessageRequest;
use App\Models\ServiceRequest;
use App\Services\ServiceRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;

class RequestMessageController extends Controller
{
    public function __construct(public ServiceRequestService $serviceRequestService) {}

    public function store(StoreRequestMessageRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $isInternal = $request->boolean('is_internal');

        /** @var array<int, UploadedFile> $files */
        $files = array_values($request->file('attachments', []));

        $this->serviceRequestService->addMessage(
            $serviceRequest,
            $request->user(),
            $request->string('body')->toString(),
            $isInternal,
            $files,
        );

        $feedback = $isInternal
            ? 'Internal note added (visible only to staff and admins).'
            : 'Reply sent successfully.';

        return back()->with('success', $feedback);
    }
}
