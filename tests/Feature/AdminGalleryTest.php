<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_the_gallery(): void
    {
        $this->get(route('admin.gallery'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_upload_a_photo(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.gallery')
            ->call('create')
            ->assertSet('showModal', true)
            ->set('caption', 'Keynote in Mumbai')
            ->set('alt', 'Anand Dubey giving a keynote in Mumbai')
            ->set('photoAlbum', 'events')
            ->set('showOnHome', true)
            ->set('image', UploadedFile::fake()->image('keynote.jpg', 1200, 900))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $photo = GalleryPhoto::sole();

        $this->assertTrue($photo->show_on_home);
        $this->assertTrue($photo->is_active);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $photo->image));
    }

    public function test_album_must_be_known(): void
    {
        $photo = GalleryPhoto::factory()->create();
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.gallery')
            ->call('edit', $photo->id)
            ->set('photoAlbum', 'holidays')
            ->call('save')
            ->assertHasErrors(['photoAlbum' => 'in']);
    }

    public function test_inactive_photos_are_hidden_from_the_gallery_and_home_page(): void
    {
        $visible = GalleryPhoto::factory()->onHome()->create(['caption' => 'Visible moment']);
        $hidden = GalleryPhoto::factory()->onHome()->create(['caption' => 'Hidden moment']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.gallery')->call('toggleActive', $hidden->id);

        $this->get(route('gallery'))->assertOk()->assertSee($visible->caption)->assertDontSee($hidden->caption);
        $this->get(route('home'))->assertOk()->assertSee($visible->caption)->assertDontSee($hidden->caption);
    }

    public function test_home_toggle_controls_the_home_carousel(): void
    {
        $photo = GalleryPhoto::factory()->create(['caption' => 'Factory floor tour']);
        $this->actingAs(User::factory()->create());

        $this->get(route('home'))->assertDontSee($photo->caption);

        Livewire::test('pages::admin.gallery')->call('toggleHome', $photo->id);

        $this->get(route('home'))->assertSee($photo->caption);
    }

    public function test_admin_can_delete_a_photo(): void
    {
        $photo = GalleryPhoto::factory()->create();
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.gallery')->call('delete', $photo->id);

        $this->assertModelMissing($photo);
    }
}
