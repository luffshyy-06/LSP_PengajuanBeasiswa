<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_application_link_resumes_after_login_for_an_approved_applicant(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $scholarship = Scholarship::create($this->program() + ['created_by' => $admin->id]);
        $applicant = $this->applicant('approved', 'disetujui@example.test');
        $pending = $this->applicant('pending', 'menunggu@example.test');
        $formUrl = route('applicant.applications.create', $scholarship);

        $this->get(route('home'))->assertOk()->assertSee($scholarship->name);
        $this->get(route('scholarships.show', $scholarship))->assertOk()
            ->assertSee('Masuk untuk Mengajukan')->assertSee($formUrl);
        $this->get($formUrl)->assertRedirectToRoute('login');

        $this->post(route('login.store'), ['email' => $applicant->email, 'password' => 'password'])
            ->assertRedirect($formUrl);
        $this->get($formUrl)->assertOk()->assertSee('Motivasi pengajuan');
        $this->get(route('applicant.scholarships.show', $scholarship))->assertOk()->assertSee($scholarship->name);
        $this->post(route('logout'))->assertRedirectToRoute('home');

        $this->get($formUrl)->assertRedirectToRoute('login');
        $this->post(route('login.store'), ['email' => $pending->email, 'password' => 'password'])
            ->assertRedirectToRoute('applicant.account-status');
        $this->get($formUrl)->assertRedirectToRoute('applicant.account-status');
    }

    public function test_upcoming_scholarships_are_listed_and_only_accept_applications_at_opening_time(): void
    {
        $this->freezeSecond();

        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = $this->applicant('approved', 'jadwal@example.test');
        $attributes = $this->program() + ['created_by' => $admin->id];
        $open = Scholarship::create($attributes);
        $upcoming = Scholarship::create(array_replace($attributes, [
            'name' => 'Beasiswa Akan Dibuka',
            'opens_at' => now()->addDays(2),
            'closes_at' => now()->addDays(3),
        ]));
        $closed = Scholarship::create(array_replace($attributes, [
            'name' => 'Beasiswa Sudah Ditutup',
            'opens_at' => now()->subDays(4),
            'closes_at' => now()->subDay(),
        ]));

        $this->get(route('scholarships.index'))->assertOk()
            ->assertSeeInOrder([$open->name, $upcoming->name])
            ->assertSee('Segera dibuka')
            ->assertDontSee($closed->name);
        $this->get(route('scholarships.show', $upcoming))->assertOk()
            ->assertSee('Pendaftaran dibuka pada')
            ->assertSee('images/cover-beasiswa.jpg')
            ->assertDontSee('Masuk untuk Mengajukan');

        $this->actingAs($applicant)->get(route('applicant.scholarships.index'))->assertOk()
            ->assertSeeInOrder([$open->name, $upcoming->name])
            ->assertSee('Segera dibuka')
            ->assertDontSee($closed->name);
        $this->get(route('applicant.scholarships.show', $upcoming))->assertOk()
            ->assertSee('Pendaftaran dibuka pada')
            ->assertDontSee('Ajukan beasiswa');
        $this->get(route('applicant.applications.create', $upcoming))->assertForbidden();
        $this->post(route('applicant.applications.store', $upcoming))
            ->assertRedirectToRoute('applicant.scholarships.show', $upcoming)
            ->assertSessionHas('error');
        $this->assertDatabaseCount('scholarship_applications', 0);

        $this->travelTo($upcoming->opens_at);
        $this->get(route('applicant.scholarships.show', $upcoming))->assertOk()->assertSee('Ajukan beasiswa');
        $this->get(route('applicant.applications.create', $upcoming))->assertOk();
    }

    public function test_admin_can_upload_replace_and_remove_scholarship_and_announcement_covers(): void
    {
        $disk = Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $program = $this->program();
        $this->actingAs($admin);
        $this->get(route('admin.scholarships.create'))->assertOk()->assertSee('multipart/form-data');

        $this->post(route('admin.scholarships.store'), $program + [
            'image' => new UploadedFile(public_path('robots.txt'), 'robots.txt', test: true),
        ])->assertSessionHasErrors('image');
        $this->get(route('admin.scholarships.create'))->assertSee('data-flash="error"', false)
            ->assertSee('Pilih gambar berformat JPG, PNG, atau WebP.');
        $this->assertDatabaseCount('scholarships', 0);

        $this->post(route('admin.scholarships.store'), $program + [
            'image' => $this->image('cover-beasiswa.jpg'),
        ])->assertRedirectToRoute('admin.scholarships.index');
        $scholarship = Scholarship::sole();
        $oldImage = $scholarship->image_path;
        $oldUrl = $scholarship->coverUrl();
        $disk->assertExists($oldImage);

        $this->get($oldUrl)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get(route('scholarships.show', $scholarship))->assertOk()->assertSee($oldUrl);

        $this->put(route('admin.scholarships.update', $scholarship), $program + [
            'image' => $this->image('beasiswa-hero.jpg'),
        ])->assertRedirectToRoute('admin.scholarships.index');
        $newImage = $scholarship->refresh()->image_path;
        $disk->assertExists($newImage);
        $disk->assertMissing($oldImage);
        $this->get($oldUrl)->assertNotFound();

        $notice = ['title' => 'Jadwal Program', 'body' => 'Jadwal pengajuan telah diterbitkan.'];
        $this->post(route('admin.announcements.store'), $notice + [
            'image' => $this->image('cover-pengumuman.jpg'),
        ])->assertRedirectToRoute('admin.announcements.index');
        $announcement = Announcement::sole();
        $noticeImage = $announcement->image_path;
        $disk->assertExists($noticeImage);

        $this->put(route('admin.announcements.update', $announcement), $notice)
            ->assertRedirectToRoute('admin.announcements.index');
        $this->assertSame($noticeImage, $announcement->refresh()->image_path);
        $this->get($announcement->coverUrl())->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get(route('announcements.show', $announcement))->assertOk()->assertSee($announcement->coverUrl());

        $this->put(route('admin.announcements.update', $announcement), $notice + ['remove_image' => 1])
            ->assertRedirectToRoute('admin.announcements.index');
        $this->assertNull($announcement->refresh()->image_path);
        $disk->assertMissing($noticeImage);
        $this->get(route('announcements.show', $announcement))->assertOk()->assertSee('images/cover-pengumuman.jpg');

        $this->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertRedirectToRoute('admin.scholarships.index');
        $disk->assertMissing($newImage);
    }

    private function applicant(string $status, string $email): User
    {
        $user = User::factory()->create(['role' => 'applicant', 'email' => $email]);
        $user->applicant()->create([
            'full_name' => 'Pendaftar Uji',
            'gender' => 'female',
            'nik_nisn' => $email,
            'phone' => '08000000000',
            'address' => 'Alamat Uji',
            'account_status' => $status,
        ]);

        return $user;
    }

    private function program(): array
    {
        return [
            'name' => 'Beasiswa Uji',
            'periode' => '2026/2027',
            'description' => 'Program bantuan pendidikan.',
            'opens_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'closes_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'fee_amount' => '25000',
        ];
    }

    private function image(string $filename): UploadedFile
    {
        return new UploadedFile(public_path('images/'.$filename), $filename, test: true);
    }
}
