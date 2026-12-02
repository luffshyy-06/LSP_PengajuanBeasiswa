<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DashboardPromotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DashboardPromotionController extends Controller
{
    public function edit(): View
    {
        $promotion = DashboardPromotion::current();

        return view('admin.dashboard-promotion', compact('promotion'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'video' => ['bail', 'nullable', 'file', 'mimetypes:'.implode(',', DashboardPromotion::MIME_TYPES), 'max:30720'],
        ], [
            'title.required' => 'Isi judul video promosi.',
            'video.mimetypes' => 'Pilih video berformat MP4 atau WebM.',
            'video.max' => 'Ukuran video maksimum 30 MB.',
            'video.uploaded' => 'Video gagal diunggah. Coba pilih berkas yang lebih kecil.',
        ]);

        $video = $validated['video'] ?? null;
        $newPath = $video?->store(DashboardPromotion::DIRECTORY, 'local');
        if ($newPath === false) {
            throw ValidationException::withMessages(['video' => 'Video gagal disimpan. Coba unggah kembali.']);
        }

        $disk = Storage::disk('local');
        try {
            $oldPath = DB::transaction(function () use ($validated, $newPath) {
                $promotion = DashboardPromotion::lockForUpdate()->findOrFail(DashboardPromotion::ID);

                if ($newPath === null && $promotion->video_path === null) {
                    throw ValidationException::withMessages(['video' => 'Unggah video yang akan ditampilkan di Beranda.']);
                }

                $oldPath = $newPath === null ? null : $promotion->video_path;
                $promotion->update([
                    'title' => $validated['title'],
                    'video_path' => $newPath ?? $promotion->video_path,
                ]);

                return $oldPath;
            });
        } catch (Throwable $exception) {
            if ($newPath !== null) {
                $disk->delete($newPath);
            }

            throw $exception;
        }

        if ($oldPath !== null) {
            $disk->delete($oldPath);
        }

        return redirect()->route('admin.dashboard.promotion.edit')
            ->with('success', 'Video promosi berhasil disimpan.');
    }

    public function destroy(): RedirectResponse
    {
        $oldPath = DB::transaction(function () {
            $promotion = DashboardPromotion::lockForUpdate()->findOrFail(DashboardPromotion::ID);
            $oldPath = $promotion->video_path;
            $promotion->update(['title' => null, 'video_path' => null]);

            return $oldPath;
        });

        if ($oldPath !== null) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('admin.dashboard.promotion.edit')
            ->with('success', 'Video promosi berhasil dihapus.');
    }
}
