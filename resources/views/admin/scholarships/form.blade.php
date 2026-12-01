<div class="row g-3 mb-4">
    <div class="col-md-8">
        <label class="form-label" for="name">Nama beasiswa</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $scholarship->name ?? '') }}" maxlength="255" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="periode">Periode</label>
        <input class="form-control" id="periode" name="periode" value="{{ old('periode', $scholarship->periode ?? '') }}" maxlength="50" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="opens_at">Pendaftaran dibuka (WIB)</label>
        <input class="form-control" id="opens_at" name="opens_at" type="datetime-local"
               value="{{ old('opens_at', isset($scholarship) ? $scholarship->opens_at->timezone(config('app.display_timezone'))->format('Y-m-d\TH:i') : '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="closes_at">Pendaftaran ditutup (WIB)</label>
        <input class="form-control" id="closes_at" name="closes_at" type="datetime-local"
               value="{{ old('closes_at', isset($scholarship) ? $scholarship->closes_at->timezone(config('app.display_timezone'))->format('Y-m-d\TH:i') : '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="fee_amount">Biaya pendaftaran (Rp)</label>
        <input class="form-control" id="fee_amount" name="fee_amount" type="number" min="0" max="9999999999.99" step="0.01"
               value="{{ old('fee_amount', $scholarship->fee_amount ?? '0') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="5" maxlength="16000">{{ old('description', $scholarship->description ?? '') }}</textarea>
    </div>
</div>
<x-cover-field :record="$scholarship ?? null" />
