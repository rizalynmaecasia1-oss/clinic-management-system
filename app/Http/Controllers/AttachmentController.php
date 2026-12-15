<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\AttachmentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function show(Appointment $appointment)
    {
        Gate::authorize('view', $appointment); // owner or admin only (IDOR protection)

        $disk = Storage::disk(AttachmentService::DISK);
        abort_unless($appointment->attachment_path && $disk->exists($appointment->attachment_path), 404);

        // Forced download: the browser never renders/executes uploaded content
        return $disk->download($appointment->attachment_path, $appointment->attachment_name ?: 'document');
    }
}
