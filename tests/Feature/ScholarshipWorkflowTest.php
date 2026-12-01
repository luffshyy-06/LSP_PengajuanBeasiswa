<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\BankAccount;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ScholarshipWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_applicant_can_follow_account_status_until_approved(): void
    {
        $profile = $this->profile('0012345678');
        $credentials = ['email' => 'pendaftar@example.test', 'password' => 'sandi-uji-123'];

        $this->post(route('register.store'), $profile + $credentials + [
            'username' => 'pendaftar-uji',
            'password_confirmation' => $credentials['password'],
        ])->assertRedirectToRoute('login');

        $this->post(route('login.store'), $credentials)->assertRedirectToRoute('applicant.account-status');
        $this->get(route('applicant.account-status'))->assertOk()->assertSee('masih menunggu verifikasi');
        $this->get(route('applicant.scholarships.index'))->assertRedirectToRoute('applicant.account-status');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('logout'))->assertRedirectToRoute('home');
        $this->assertGuest();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirectToRoute('admin.dashboard');
        $this->get(route('login'))->assertRedirectToRoute('admin.dashboard');
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.applicants.index'))->assertOk()->assertSee($profile['full_name']);

        $applicant = User::where('email', $credentials['email'])->firstOrFail()->applicant;
        $reviewPage = route('admin.applicants.show', $applicant);
        $this->get($reviewPage)->assertOk()->assertSee($profile['nik_nisn']);
        $this->from($reviewPage)->patch(route('admin.applicants.verify', $applicant), [
            'account_status' => 'rejected',
        ])->assertRedirect($reviewPage)->assertSessionHas('success');
        $this->post(route('logout'));

        $this->post(route('login.store'), $credentials)->assertRedirectToRoute('applicant.account-status');
        $this->get(route('applicant.account-status'))->assertOk()->assertSee('pendaftaran akun Anda ditolak');
        $this->get(route('applicant.profile.index'))->assertRedirectToRoute('applicant.account-status');

        $this->travelTo(Carbon::parse('2026-12-01 15:07:00 UTC'));
        $this->actingAs($admin)->from($reviewPage)->patch(route('admin.applicants.verify', $applicant), [
            'account_status' => 'approved',
        ])->assertRedirect($reviewPage);
        $this->assertDatabaseHas('applicants', [
            'id' => $applicant->id,
            'account_reviewed_at' => '2026-12-01 15:07:00',
        ]);
        $this->get($reviewPage)->assertOk()->assertSee('01/12/2026 22:07 WIB');

        $this->post(route('logout'));
        $this->post(route('login.store'), $credentials)->assertRedirectToRoute('applicant.dashboard');
        $this->get(route('applicant.account-status'))->assertOk()->assertSee('01/12/2026 22:07 WIB');
        $this->get(route('applicant.dashboard'))->assertOk()->assertSee($profile['full_name']);

        $this->get(route('applicant.profile.index'))->assertOk()->assertSee($profile['full_name']);
        $this->get(route('applicant.profile.edit'))->assertOk()->assertSee(route('applicant.profile.update'));
        $profile['full_name'] = 'Nama Setelah Diubah';
        $this->put(route('applicant.profile.update'), $profile)->assertRedirectToRoute('applicant.profile.index');
        $this->get(route('applicant.profile.index'))->assertOk()->assertSee($profile['full_name']);
    }

    public function test_applicant_and_admin_can_complete_application_and_payment_verification(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->approvedApplicant('0000000001');
        $otherUser = $this->approvedApplicant('0000000002');
        $scholarship = Scholarship::create($this->scholarshipData() + ['created_by' => $admin->id]);
        $otherScholarship = Scholarship::create([
            'name' => 'Beasiswa Cadangan',
            'created_by' => $admin->id,
        ] + $this->scholarshipData());

        $bank = BankAccount::create([
            'bank_name' => 'Bank Uji',
            'account_number' => '001234',
            'account_holder_name' => 'Panitia Uji',
            'is_active' => true,
        ]);
        $inactive = BankAccount::create([
            'bank_name' => 'Bank Nonaktif',
            'account_number' => '004321',
            'account_holder_name' => 'Panitia Uji',
            'is_active' => false,
        ]);

        $catalogue = route('applicant.scholarships.index');
        $scholarshipLink = 'href="'.route('applicant.scholarships.show', $scholarship).'"';
        $this->actingAs($user)->get($catalogue)->assertOk()->assertSee($scholarshipLink, false);
        $this->get(route('applicant.scholarships.show', $scholarship))->assertOk()->assertSee('Ajukan beasiswa');
        $this->get(route('applicant.applications.create', $scholarship))->assertOk()
            ->assertSee(route('applicant.applications.store', $scholarship));

        $submittedApplication = [
            'motivation' => 'Saya ingin melanjutkan pendidikan.',
            'document' => $this->upload('pengajuan.pdf', "%PDF-1.4\n%%EOF"),
        ];
        $this->post(route('applicant.applications.store', $scholarship), $submittedApplication)
            ->assertRedirectToRoute('applicant.applications.index');
        $application = $user->applicant->applications()->sole();
        $this->assertSame('pending', $application->status);
        Storage::disk('local')->assertExists($application->document_path);
        Storage::disk('public')->assertMissing($application->document_path);

        $applicationUrl = route('applicant.applications.show', $application);
        $this->get($catalogue)->assertOk()
            ->assertSee($scholarship->name)
            ->assertSee('Sudah diajukan')
            ->assertSee('href="'.$applicationUrl.'"', false)
            ->assertDontSee($scholarshipLink, false)
            ->assertSee('href="'.route('applicant.scholarships.show', $otherScholarship).'"', false);

        $this->post(route('applicant.applications.store', $scholarship), $submittedApplication)
            ->assertRedirectToRoute('applicant.applications.show', $application)->assertSessionHas('error');
        $this->assertDatabaseCount('scholarship_applications', 1);

        $this->get(route('applicant.applications.index'))->assertOk()->assertSee($scholarship->name);
        $this->get($applicationUrl)->assertOk()
            ->assertSee($submittedApplication['motivation'])
            ->assertSee('Menunggu verifikasi');
        $this->get(route('applicant.applications.document', $application))->assertDownload();
        $paymentsPage = route('applicant.payments.index');
        $this->get($paymentsPage)->assertOk()->assertDontSee('Perlu konfirmasi pembayaran');
        $this->get(route('applicant.payments.create', $application))->assertForbidden();
        $this->post(route('applicant.payments.store', $application))->assertForbidden();

        $this->actingAs($otherUser)->get($catalogue)->assertOk()
            ->assertSee($scholarshipLink, false)
            ->assertDontSee($applicationUrl)
            ->assertDontSee('Sudah diajukan');
        $this->get(route('applicant.applications.document', $application))->assertNotFound();
        $this->get($applicationUrl)->assertNotFound();
        $this->post(route('applicant.payments.store', $application))->assertNotFound();

        $adminApplication = route('admin.applications.show', $application);
        $this->actingAs($admin)->get(route('admin.applications.index'))->assertOk()->assertSee($scholarship->name);
        $this->get($adminApplication)->assertOk()->assertSee($submittedApplication['motivation']);
        $this->get(route('admin.applications.document', $application))->assertDownload();
        $this->from($adminApplication)->patch(route('admin.applications.verify', $application), ['status' => 'approved'])
            ->assertRedirect($adminApplication)->assertSessionHas('success');
        $this->from($adminApplication)->patch(route('admin.applications.verify', $application), ['status' => 'rejected'])
            ->assertRedirect($adminApplication)->assertSessionHas('error');
        $this->assertSame('approved', $application->refresh()->status);

        $paymentForm = route('applicant.payments.create', $application);
        $this->actingAs($otherUser)->get($paymentsPage)->assertOk()
            ->assertDontSee($scholarship->name)
            ->assertDontSee($paymentForm);

        $this->actingAs($user)->get($paymentsPage)->assertOk()
            ->assertSee('Perlu konfirmasi pembayaran')
            ->assertSee($scholarship->name)
            ->assertSee('Rp 50.000,00')
            ->assertSee($paymentForm);
        $this->get(route('applicant.applications.show', $application))->assertOk()->assertSee($paymentForm);

        $paymentStore = route('applicant.payments.store', $application);
        $this->get($paymentForm)->assertOk()->assertSee($paymentStore)->assertSee($bank->account_number)
            ->assertDontSee($inactive->bank_name);

        $submittedPayment = [
            'sender_name' => 'Pengirim Uji',
            'payment_date' => today()->toDateString(),
        ];
        $this->from($paymentForm)->post($paymentStore, $submittedPayment + [
            'bank_account_id' => $inactive->id,
            'proof_image' => $this->proof(),
        ])->assertRedirect($paymentForm)->assertSessionHasErrors('bank_account_id');

        $submittedPayment['bank_account_id'] = $bank->id;
        $this->post($paymentStore, $submittedPayment + ['proof_image' => $this->proof()])
            ->assertRedirectToRoute('applicant.payments.index');
        $payment = $application->payment()->sole();
        $oldProof = $payment->proof_image;
        Storage::disk('local')->assertExists($oldProof);
        Storage::disk('public')->assertMissing($oldProof);

        $this->get($paymentsPage)->assertOk()
            ->assertSee($scholarship->name)
            ->assertDontSee('Perlu konfirmasi pembayaran');
        $this->get(route('applicant.payments.show', $payment))->assertOk()->assertSee('Menunggu verifikasi');
        $this->get(route('applicant.payments.proof', $payment))->assertDownload();

        $this->actingAs($otherUser)->get(route('applicant.payments.proof', $payment))->assertNotFound();
        $this->get(route('applicant.payments.show', $payment))->assertNotFound();

        $adminPayment = route('admin.payments.show', $payment);
        $paymentVerify = route('admin.payments.verify', $payment);
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk()->assertSee($scholarship->name);
        $this->get($adminPayment)->assertOk()->assertSee($submittedPayment['sender_name']);
        $this->get(route('admin.payments.proof', $payment))->assertDownload();
        $this->from($adminPayment)->patch($paymentVerify, ['status' => 'rejected'])
            ->assertRedirect($adminPayment)->assertSessionHas('success');

        $this->actingAs($user)->get($paymentsPage)->assertOk()
            ->assertSee('Perlu konfirmasi pembayaran')
            ->assertSee('Bukti pembayaran ditolak.')
            ->assertSee('Kirim ulang bukti')
            ->assertSee($paymentForm);
        $this->get(route('applicant.payments.show', $payment))->assertOk()->assertSee('Kirim ulang bukti');
        $this->get($paymentForm)->assertOk()->assertSee($submittedPayment['sender_name']);
        $this->post($paymentStore, $submittedPayment + ['proof_image' => $this->proof()])
            ->assertRedirectToRoute('applicant.payments.index');

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertNull($payment->reviewed_at);
        $this->assertDatabaseCount('payments', 1);
        Storage::disk('local')->assertExists($payment->proof_image);
        Storage::disk('local')->assertMissing($oldProof);

        $this->actingAs($admin)->from($adminPayment)->patch($paymentVerify, ['status' => 'approved'])
            ->assertRedirect($adminPayment)->assertSessionHas('success');
        $this->actingAs($user)->get($paymentsPage)->assertOk()->assertDontSee('Perlu konfirmasi pembayaran');
        $this->get(route('applicant.payments.show', $payment))->assertOk()->assertSee('Disetujui');
        $this->get($paymentForm)->assertRedirectToRoute('applicant.payments.show', $payment);

        $this->actingAs($admin)->from($adminApplication)->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertRedirect($adminApplication)->assertSessionHas('error');
        $this->from($adminPayment)->delete(route('admin.bank-accounts.destroy', $bank))
            ->assertRedirect($adminPayment)->assertSessionHas('error');
    }

    public function test_admin_can_manage_scholarships_accounts_and_announcements(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->approvedApplicant('0000000001');
        $this->actingAs($admin);
        $this->get(route('admin.scholarships.index'))->assertOk();
        $this->get(route('admin.scholarships.create'))->assertOk();

        $scholarshipData = $this->scholarshipData();
        $this->post(route('admin.scholarships.store'), $scholarshipData)
            ->assertRedirectToRoute('admin.scholarships.index');
        $scholarship = Scholarship::sole();
        $this->get(route('admin.scholarships.show', $scholarship))->assertOk()->assertSee($scholarshipData['name']);
        $this->get(route('admin.scholarships.edit', $scholarship))->assertOk()->assertSee($scholarshipData['opens_at']);
        $scholarshipData['name'] = 'Beasiswa yang Diperbarui';
        $this->put(route('admin.scholarships.update', $scholarship), $scholarshipData)
            ->assertRedirectToRoute('admin.scholarships.index');
        $this->assertSame($scholarshipData['name'], $scholarship->refresh()->name);

        $this->get(route('admin.bank-accounts.index'))->assertOk();
        $bankForm = route('admin.bank-accounts.create');
        $this->get($bankForm)->assertOk();
        $bankInput = [
            'bank_name' => 'Bank Uji',
            'account_number' => '0012345',
            'account_holder_name' => 'Panitia Uji',
            'is_active' => '1',
        ];
        $this->post(route('admin.bank-accounts.store'), $bankInput)->assertRedirectToRoute('admin.bank-accounts.index');
        $this->from($bankForm)->post(route('admin.bank-accounts.store'), $bankInput)
            ->assertRedirect($bankForm)->assertSessionHasErrors('account_number');
        $bankAccount = BankAccount::sole();
        $this->get(route('admin.bank-accounts.edit', $bankAccount))->assertOk()->assertSee($bankInput['account_number']);
        $bankInput['is_active'] = '0';
        $this->put(route('admin.bank-accounts.update', $bankAccount), $bankInput)
            ->assertRedirectToRoute('admin.bank-accounts.index');
        $this->assertEquals(0, $bankAccount->refresh()->is_active);
        $this->delete(route('admin.bank-accounts.destroy', $bankAccount))->assertRedirectToRoute('admin.bank-accounts.index');

        $this->get(route('admin.announcements.index'))->assertOk();
        $this->get(route('admin.announcements.create'))->assertOk();
        $announcementInput = [
            'title' => 'Jadwal Seleksi',
            'body' => 'Seleksi dimulai hari Senin.',
            'scholarship_id' => $scholarship->id,
        ];
        $this->post(route('admin.announcements.store'), $announcementInput)->assertRedirectToRoute('admin.announcements.index');
        $announcement = Announcement::sole();
        $this->get(route('admin.announcements.show', $announcement))->assertOk()->assertSee($announcementInput['body']);
        $this->get(route('admin.announcements.edit', $announcement))->assertOk()->assertSee($announcementInput['title']);
        $announcementInput['body'] = 'Seleksi dimulai hari Selasa.';
        $this->put(route('admin.announcements.update', $announcement), $announcementInput)
            ->assertRedirectToRoute('admin.announcements.index');

        $this->actingAs($user)->get(route('applicant.announcements.index'))->assertOk()->assertSee($announcementInput['title']);
        $this->get(route('applicant.announcements.show', $announcement))->assertOk()->assertSee($announcementInput['body']);

        $this->actingAs($admin)->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertRedirectToRoute('admin.scholarships.index');
        $this->assertNull($announcement->refresh()->scholarship_id);
        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirectToRoute('admin.announcements.index');
        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_scholarship_schedule_uses_wib_when_created_and_edited(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = $this->approvedApplicant('0000000001');
        $schedule = [
            'opens_at' => '2027-01-15T00:30',
            'closes_at' => '2027-01-15T02:45',
        ] + $this->scholarshipData();

        $this->actingAs($admin)->post(route('admin.scholarships.store'), $schedule)
            ->assertRedirectToRoute('admin.scholarships.index');
        $scholarship = Scholarship::sole();
        $this->assertDatabaseHas('scholarships', [
            'id' => $scholarship->id,
            'opens_at' => '2027-01-14 17:30:00',
            'closes_at' => '2027-01-14 19:45:00',
        ]);
        $this->get(route('admin.scholarships.edit', $scholarship))->assertOk()
            ->assertSee('value="2027-01-15T00:30"', false)
            ->assertSee('value="2027-01-15T02:45"', false);

        $this->actingAs($applicant)->get(route('applicant.scholarships.show', $scholarship))->assertOk()
            ->assertSee('15/01/2027 00:30 WIB')
            ->assertSee('15/01/2027 02:45 WIB');

        $this->actingAs($admin)->put(route('admin.scholarships.update', $scholarship), [
            'opens_at' => '2027-01-17T00:30',
            'closes_at' => '2027-01-16T17:30:00+00:00',
        ] + $schedule)->assertSessionHasErrors('closes_at');

        $this->put(route('admin.scholarships.update', $scholarship), [
            'opens_at' => '2027-01-17T00:30',
            'closes_at' => '2027-01-17T03:15',
        ] + $schedule)->assertRedirectToRoute('admin.scholarships.index');
        $this->get(route('admin.scholarships.index'))->assertOk()
            ->assertSee('17/01/2027 00:30')
            ->assertSee('17/01/2027 03:15');
        $this->get(route('admin.scholarships.show', $scholarship))->assertOk()
            ->assertSee('17/01/2027 00:30 WIB')
            ->assertSee('17/01/2027 03:15 WIB');
        $this->get(route('scholarships.show', $scholarship))->assertOk()
            ->assertSee('17/01/2027 00:30 WIB')
            ->assertSee('17/01/2027 03:15 WIB');

        $this->travelTo(Carbon::parse('2027-01-16 17:29:59 UTC'));
        $this->actingAs($applicant)->get(route('applicant.scholarships.show', $scholarship))->assertOk()
            ->assertSee('17/01/2027 00:30 WIB')
            ->assertSee('17/01/2027 03:15 WIB')
            ->assertDontSee('Ajukan beasiswa');
        $this->travelTo(Carbon::parse('2027-01-16 17:30:00 UTC'));
        $this->get(route('applicant.scholarships.show', $scholarship))->assertOk()->assertSee('Ajukan beasiswa');
    }

    public function test_announcement_date_uses_wib_in_admin_applicant_and_public_pages(): void
    {
        $this->travelTo(Carbon::parse('2026-11-28 17:30:00 UTC'));
        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = $this->approvedApplicant('0000000001');
        $notice = ['title' => 'Jadwal Seleksi', 'body' => 'Informasi jadwal seleksi.'];

        $this->actingAs($admin)->post(route('admin.announcements.store'), $notice)
            ->assertRedirectToRoute('admin.announcements.index');
        $announcement = Announcement::sole();

        $this->travelTo(Carbon::parse('2026-11-29 17:30:00 UTC'));
        $this->put(route('admin.announcements.update', $announcement), [
            'body' => 'Informasi terbaru jadwal seleksi.',
        ] + $notice)->assertRedirectToRoute('admin.announcements.index');
        $this->get(route('admin.announcements.index'))->assertOk()
            ->assertSee('29/11/2026')
            ->assertDontSee('28/11/2026');
        $this->get(route('admin.announcements.show', $announcement))->assertOk()->assertSee('29/11/2026');
        $this->get(route('announcements.index'))->assertOk()->assertSee('29 Nov 2026');

        $this->actingAs($applicant)->get(route('applicant.announcements.index'))->assertOk()->assertSee('29 Nov 2026');
        $this->get(route('applicant.announcements.show', $announcement))->assertOk()->assertSee('29/11/2026');
    }

    public function test_closed_and_rejected_applications_cannot_proceed_to_payment(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->approvedApplicant('0000000001');

        $openScholarship = Scholarship::create($this->scholarshipData() + ['created_by' => $admin->id]);
        $closedScholarship = Scholarship::create(array_replace($this->scholarshipData(), [
            'name' => 'Beasiswa Periode Lama',
            'opens_at' => now()->subWeek(),
            'closes_at' => now()->subDay(),
            'created_by' => $admin->id,
        ]));

        $this->actingAs($user)->get(route('applicant.scholarships.index'))->assertOk()
            ->assertSee($openScholarship->name)->assertDontSee($closedScholarship->name);
        $this->get(route('applicant.applications.create', $closedScholarship))->assertForbidden();
        $this->post(route('applicant.applications.store', $closedScholarship))
            ->assertRedirectToRoute('applicant.scholarships.show', $closedScholarship)->assertSessionHas('error');
        $this->assertDatabaseCount('scholarship_applications', 0);

        $this->post(route('applicant.applications.store', $openScholarship), [
            'motivation' => 'Saya mengajukan bantuan pendidikan.',
            'document' => $this->upload('pengajuan.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertRedirectToRoute('applicant.applications.index');
        $application = $user->applicant->applications()->sole();

        $adminPage = route('admin.applications.show', $application);
        $this->actingAs($admin)->from($adminPage)->patch(route('admin.applications.verify', $application), [
            'status' => 'rejected',
        ])->assertRedirect($adminPage)->assertSessionHas('success');

        $this->actingAs($user)->get(route('applicant.scholarships.index'))->assertOk()
            ->assertSee('Sudah diajukan')
            ->assertDontSee('href="'.route('applicant.scholarships.show', $openScholarship).'"', false);
        $this->get(route('applicant.applications.show', $application))->assertOk()
            ->assertSee('Ditolak')->assertDontSee('Konfirmasi pembayaran');
        $this->get(route('applicant.payments.index'))->assertOk()->assertDontSee('Perlu konfirmasi pembayaran');
        $this->get(route('applicant.payments.create', $application))->assertForbidden();
        $this->post(route('applicant.payments.store', $application))->assertForbidden();
    }

    private function approvedApplicant(string $identity): User
    {
        $user = User::factory()->create(['role' => 'applicant']);
        $user->applicant()->create($this->profile($identity) + ['account_status' => 'approved']);

        return $user;
    }

    private function profile(string $identity): array
    {
        return [
            'full_name' => 'Pendaftar Uji',
            'gender' => 'female',
            'nik_nisn' => $identity,
            'phone' => '080000000000',
            'address' => 'Alamat Uji',
        ];
    }

    private function scholarshipData(): array
    {
        return [
            'name' => 'Beasiswa Pendidikan',
            'periode' => '2026/2027',
            'description' => 'Bantuan pendidikan.',
            'opens_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'closes_at' => now()->addDays(7)->format('Y-m-d\TH:i'),
            'fee_amount' => '50000.00',
        ];
    }

    private function proof(): UploadedFile
    {
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+XvJ0AAAAASUVORK5CYII=');

        return $this->upload('transfer.png', $image);
    }

    private function upload(string $name, string $contents): UploadedFile
    {
        $disk = Storage::disk('local');
        $path = 'fixtures/'.$name;
        $disk->put($path, $contents);

        return new UploadedFile($disk->path($path), $name, test: true);
    }
}
