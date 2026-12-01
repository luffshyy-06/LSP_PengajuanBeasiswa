@props(['record' => null])

<div class="cover-upload mb-4" data-cover-upload>
    <div>
        <label for="image" class="form-label">Gambar sampul</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('image') is-invalid @enderror" aria-describedby="cover-help" data-cover-input>
        <p id="cover-help" class="form-text mb-0">JPG, PNG, atau WebP. Maksimum 4 MB. Gambar lanskap cocok untuk kartu.</p>

        @error('image')
            <p class="invalid-feedback">{{ $message }}</p>
        @enderror

        @if ($record?->image_path)
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="remove_image" name="remove_image"
                       @checked(old('remove_image')) data-cover-remove>
                <label class="form-check-label" for="remove_image">Hapus gambar saat ini</label>
            </div>
        @endif
    </div>

    <div class="cover-upload-preview" data-cover-preview @if (!$record?->image_path || old('remove_image')) hidden @endif>
        <img alt="Pratinjau gambar sampul" data-cover-preview-image data-current-cover="{{ $record?->image_path ? $record->coverUrl() : '' }}"
             @if ($record?->image_path) src="{{ $record->coverUrl() }}" @endif>
    </div>
</div>
