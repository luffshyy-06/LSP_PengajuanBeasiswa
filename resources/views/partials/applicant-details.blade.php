<dl class="row mb-0">
    <dt class="col-sm-4">Nama lengkap</dt><dd class="col-sm-8">{{ $applicant->full_name }}</dd>
    <dt class="col-sm-4">Nama pengguna</dt><dd class="col-sm-8">{{ $applicant->user->username }}</dd>
    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $applicant->user->email }}</dd>
    <dt class="col-sm-4">Jenis kelamin</dt><dd class="col-sm-8">{{ $applicant->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</dd>
    <dt class="col-sm-4">NIK / NISN</dt><dd class="col-sm-8">{{ $applicant->nik_nisn }}</dd>
    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $applicant->phone }}</dd>
    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8 text-break" style="white-space: pre-wrap">{{ $applicant->address }}</dd>
    <dt class="col-sm-4">Status akun</dt><dd class="col-sm-8"><x-status-badge :status="$applicant->account_status" /></dd>
</dl>
