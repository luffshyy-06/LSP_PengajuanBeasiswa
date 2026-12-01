<div class="mb-3">
    <label class="form-label" for="title">Judul pengumuman</label>
    <input class="form-control" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" maxlength="255" required>
</div>
<div class="mb-3">
    <label class="form-label" for="scholarship_id">Beasiswa terkait</label>
    <select class="form-select" id="scholarship_id" name="scholarship_id">
        <option value="">Pengumuman umum</option>
        @foreach ($scholarships as $scholarship)
            <option value="{{ $scholarship->id }}" @selected(old('scholarship_id', $announcement->scholarship_id ?? null) == $scholarship->id)>
                {{ $scholarship->name }} ({{ $scholarship->periode }})
            </option>
        @endforeach
    </select>
</div>
<div class="mb-4">
    <label class="form-label" for="body">Isi pengumuman</label>
    <textarea class="form-control" id="body" name="body" rows="7" maxlength="16000" required>{{ old('body', $announcement->body ?? '') }}</textarea>
</div>
<x-cover-field :record="$announcement ?? null" />
