<?php

namespace Tests\Feature;

use App\Models\DashboardPromotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_the_public_homepage_video(): void
    {
        $disk = Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create(['role' => 'applicant']);
        $applicant->applicant()->create([
            'full_name' => 'Pendaftar Uji',
            'gender' => 'female',
            'nik_nisn' => '0000000001',
            'phone' => '0800000000',
            'address' => 'Alamat Uji',
            'account_status' => 'approved',
        ]);

        $title = 'Peluang Pendidikan Bersama Beasiswa LSP';
        $edit = route('admin.dashboard.promotion.edit');
        $update = route('admin.dashboard.promotion.update');

        $this->get(route('home'))->assertOk()->assertDontSee('<video', false);

        $this->actingAs($applicant)->get($edit)->assertForbidden();
        $this->put($update, ['title' => $title])->assertForbidden();
        $this->get(route('applicant.dashboard'))->assertOk()->assertDontSee('<video', false);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee($edit);
        $this->get($edit)->assertOk()->assertSee('name="video"', false);
        $this->from($edit)->put($update, ['title' => $title])->assertSessionHasErrors('video');
        $this->from($edit)->put($update, [
            'title' => $title,
            'video' => $this->upload('bukan-video.mp4', 'not a video'),
        ])->assertSessionHasErrors('video');

        $this->put($update, [
            'title' => $title,
            'video' => $this->video('promo.mp4'),
        ])->assertRedirect($edit)->assertSessionHasNoErrors();
        $path = DashboardPromotion::current()->video_path;
        $url = route('media.promotion', ['filename' => basename($path)]);
        $disk->assertExists($path);

        $this->post(route('logout'))->assertRedirectToRoute('home');
        $this->assertGuest();
        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['class="portal-hero"', 'id="promotion-title"', 'id="available-programs"'], false)
            ->assertSee('<video', false)
            ->assertSee($title)
            ->assertSee($url);
        $this->get($url, ['Range' => 'bytes=0-7'])
            ->assertStatus(206)->assertHeader('Content-Type', 'video/mp4')->assertHeader('Accept-Ranges', 'bytes');
        $this->get(route('announcements.index'))->assertOk()->assertDontSee($url);
        $this->actingAs($applicant)->get(route('applicant.dashboard'))->assertOk()->assertDontSee($url);

        $this->actingAs($admin)->put($update, ['title' => 'Judul diperbarui'])->assertRedirect($edit);
        $this->assertSame($path, DashboardPromotion::current()->video_path);

        $this->put($update, [
            'title' => $title,
            'video' => $this->video('promo-baru.mp4'),
        ])->assertRedirect($edit);
        $newPath = DashboardPromotion::current()->video_path;
        $disk->assertExists($newPath);
        $disk->assertMissing($path);
        $this->get($url)->assertNotFound();

        $this->delete(route('admin.dashboard.promotion.destroy'))->assertRedirect($edit);
        $this->assertNull(DashboardPromotion::current()->video_path);
        $disk->assertMissing($newPath);
        $this->get(route('home'))->assertOk()->assertDontSee('<video', false);
    }

    private function video(string $name): UploadedFile
    {
        $mp4Header = "\x00\x00\x00\x18ftypisom\x00\x00\x02\x00isomiso2";

        return $this->upload($name, $mp4Header);
    }

    private function upload(string $name, string $contents): UploadedFile
    {
        $disk = Storage::disk('local');
        $path = 'fixtures/'.$name;
        $disk->put($path, $contents);

        return new UploadedFile($disk->path($path), $name, test: true);
    }
}
