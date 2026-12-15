<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    public const DISK = 'local'; // private disk (storage/app/private), NOT publicly web-accessible

    /** @return array{attachment_path: string, attachment_name: string} */
    public function store(UploadedFile $file): array
    {
        // Extension is derived from the file CONTENT, filename is random (no path traversal / double extension)
        $path = $file->storeAs('attachments', Str::uuid()->toString().'.'.$file->extension(), self::DISK);

        $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', $file->getClientOriginalName());
        $name = Str::limit($name ?: 'document', 100, '');

        return ['attachment_path' => $path, 'attachment_name' => $name];
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
