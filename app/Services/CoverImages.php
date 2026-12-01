<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CoverImages
{
    public const RULES = [
        'image' => 'bail|nullable|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000',
        'remove_image' => 'sometimes|boolean',
    ];

    public const MESSAGES = [
        'image.image' => 'Pilih gambar berformat JPG, PNG, atau WebP.',
        'image.mimes' => 'Pilih gambar berformat JPG, PNG, atau WebP.',
        'image.max' => 'Ukuran gambar maksimum 4 MB.',
        'image.dimensions' => 'Dimensi gambar maksimum 5.000 × 5.000 piksel.',
        'image.uploaded' => 'Gambar gagal diunggah. Coba pilih berkas yang lebih kecil.',
    ];

    public function save(Model $content, array $validated, string $directory): void
    {
        $image = $validated['image'] ?? null;
        $newPath = $image instanceof UploadedFile ? $image->store($directory, 'local') : null;

        if ($newPath === false) {
            throw ValidationException::withMessages(['image' => 'Gambar gagal disimpan. Coba unggah kembali.']);
        }

        $attributes = Arr::except($validated, ['image', 'remove_image']);
        $replace = $newPath !== null || ($validated['remove_image'] ?? false);

        try {
            $oldPath = DB::transaction(function () use ($content, $attributes, $replace, $newPath) {
                $record = $content->exists
                    ? $content->newQuery()->lockForUpdate()->findOrFail($content->getKey())
                    : $content;

                $oldPath = $replace ? $record->image_path : null;
                $record->fill($attributes);
                if ($replace) {
                    $record->image_path = $newPath;
                }
                $record->save();

                return $oldPath;
            });
        } catch (Throwable $exception) {
            $this->forget($newPath);

            throw $exception;
        }

        $this->forget($oldPath);
    }

    public function forget(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }
    }

    public function response(?string $path, string $directory, string $filename): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless(
            $path === $directory.'/'.$filename && $disk->exists($path),
            404
        );

        return $disk->response($path, $filename, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
