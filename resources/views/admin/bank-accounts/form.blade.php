<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label" for="bank_name">Nama bank</label>
        <input class="form-control" id="bank_name" name="bank_name" value="{{ old('bank_name', $bankAccount->bank_name ?? '') }}" maxlength="255" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="account_number">Nomor rekening</label>
        <input class="form-control" id="account_number" name="account_number" inputmode="numeric"
               value="{{ old('account_number', $bankAccount->account_number ?? '') }}" maxlength="255" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="account_holder_name">Nama pemilik rekening</label>
        <input class="form-control" id="account_holder_name" name="account_holder_name"
               value="{{ old('account_holder_name', $bankAccount->account_holder_name ?? '') }}" maxlength="255" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="is_active">Status rekening</label>
        <select class="form-select" id="is_active" name="is_active" required>
            <option value="1" @selected((string) old('is_active', isset($bankAccount) ? (int) $bankAccount->is_active : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('is_active', isset($bankAccount) ? (int) $bankAccount->is_active : 1) === '0')>Nonaktif</option>
        </select>
    </div>
</div>
