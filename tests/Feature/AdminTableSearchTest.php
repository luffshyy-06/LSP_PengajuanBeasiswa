<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\BankAccount;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class AdminTableSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_tables_filter_their_records_before_paginating(): void
    {
        $this->freezeSecond();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        for ($index = 1; $index <= 12; $index++) {
            $this->createTableRecords($admin, $index);
        }

        $tables = [
            'admin.applicants.index' => ['applicants', 'SELEKSI.example.test'],
            'admin.scholarships.index' => ['scholarships', '2026/2027'],
            'admin.applications.index' => ['applications', 'Jalur Prestasi'],
            'admin.payments.index' => ['payments', 'Pendaftar Seleksi'],
            'admin.bank-accounts.index' => ['bankAccounts', '00007'],
            'admin.announcements.index' => ['announcements', 'Jalur Prestasi'],
        ];

        foreach ($tables as $destination => [$variable, $term]) {
            $indexUrl = route($destination);
            $searchUrl = route($destination, ['search' => $term]);
            $nextPage = route($destination, ['search' => $term, 'page' => 2]);

            $this->get($indexUrl)->assertOk()
                ->assertViewHas($variable, fn (LengthAwarePaginator $data) => $data->total() === 12 && $data->count() === 10);
            $this->get($searchUrl)->assertOk()
                ->assertSee('Halaman 1/2')
                ->assertSee('name="search"', false)
                ->assertSee($nextPage)
                ->assertViewHas($variable, fn (LengthAwarePaginator $data) => $data->total() === 11 && $data->count() === 10 && $data->first()->getKey() === 11);
            $this->get($nextPage)->assertOk()
                ->assertSee('Halaman 2/2')
                ->assertViewHas($variable, fn (LengthAwarePaginator $data) => $data->total() === 11 && $data->count() === 1 && $data->first()->getKey() === 1);
        }

        $searchCases = [
            ['admin.applicants.index', 'applicants', 'ditolak', 1],
            ['admin.applications.index', 'applications', 'disetujui', 12],
            ['admin.payments.index', 'payments', 'Menunggu verifikasi', 11],
            ['admin.bank-accounts.index', 'bankAccounts', 'nonaktif', 1],
            ['admin.bank-accounts.index', 'bankAccounts', '0', 11],
            ['admin.announcements.index', 'announcements', '100%', 1],
            ['admin.announcements.index', 'announcements', '1000', 1],
            ['admin.announcements.index', 'announcements', 'umum', 1],
        ];

        foreach ($searchCases as [$destination, $variable, $term, $total]) {
            $this->get(route($destination, ['search' => $term]))->assertOk()
                ->assertSee($total <= 10 ? 'Halaman 1/1' : 'Halaman 1/2')
                ->assertViewHas($variable, fn (LengthAwarePaginator $data) => $data->total() === $total);
        }

        $this->get(route('admin.announcements.index', ['search' => '100%', 'page' => 5]))
            ->assertOk()->assertSee('Halaman 1/1')->assertSee('Dukungan 100% untuk Peserta');
        $this->get(route('admin.scholarships.index', ['search' => 'Tidak ditemukan sama sekali']))
            ->assertOk()->assertSee('Halaman 1/1')->assertSee('Tidak ada data yang cocok dengan pencarian.');
    }

    private function createTableRecords(User $admin, int $index): void
    {
        $archived = $index === 12;
        $user = User::factory()->create([
            'email' => 'pendaftar'.$index.'@'.($archived ? 'arsip' : 'seleksi').'.example.test',
            'role' => 'applicant',
        ]);
        $applicant = $user->applicant()->create([
            'full_name' => ($archived ? 'Pendaftar Arsip ' : 'Pendaftar Seleksi ').$index,
            'gender' => 'female',
            'nik_nisn' => '000000000'.$index,
            'phone' => '0800000000',
            'address' => 'Alamat Uji',
            'account_status' => $archived ? 'rejected' : 'approved',
        ]);
        $scholarship = Scholarship::create([
            'name' => ($archived ? 'Beasiswa Arsip ' : 'Beasiswa Jalur Prestasi ').$index,
            'periode' => $archived ? '2024/2025' : '2026/2027',
            'opens_at' => now()->subWeek(),
            'closes_at' => now()->addWeek(),
            'fee_amount' => '50000.00',
            'created_by' => $admin->id,
        ]);
        $application = $applicant->applications()->create([
            'scholarship_id' => $scholarship->id,
            'motivation' => 'Motivasi untuk melanjutkan pendidikan.',
            'document_path' => 'applications/dokumen.pdf',
            'status' => 'approved',
        ]);
        $account = BankAccount::create([
            'bank_name' => 'Bank Uji '.$index,
            'account_number' => $archived ? '999999' : '00007'.$index,
            'account_holder_name' => 'Panitia Beasiswa',
            'is_active' => ! $archived,
        ]);
        $application->payment()->create([
            'bank_account_id' => $account->id,
            'sender_name' => 'Pengirim Uji '.$index,
            'payment_date' => now()->toDateString(),
            'proof_image' => 'payments/bukti.png',
            'status' => $archived ? 'rejected' : 'pending',
        ]);
        Announcement::create([
            'title' => match ($index) {
                1 => 'Dukungan 100% untuk Peserta',
                12 => 'Informasi 1000 Peserta',
                default => 'Informasi Program '.$index,
            },
            'body' => 'Informasi pendaftaran.',
            'scholarship_id' => $archived ? null : $scholarship->id,
            'created_by' => $admin->id,
        ]);
    }
}
