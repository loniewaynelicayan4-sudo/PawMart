<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Saves and removes product photos in public/uploads/items. */
class ImageUploader
{
    private function directory(): string
    {
        return public_path('uploads/items');
    }

    /** Store a validated upload under a random name and return that file name. */
    public function store(UploadedFile $file): string
    {
        // extension() is guessed from the real file contents, not from the name the user sent.
        $name = Str::random(40).'.'.$file->extension();
        $file->move($this->directory(), $name);

        return $name;
    }

    public function delete(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $path = $this->directory().DIRECTORY_SEPARATOR.basename($fileName);   // basename() blocks ../ tricks

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
