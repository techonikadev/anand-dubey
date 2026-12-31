<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_media(): void
    {
        $this->get(route('admin.media'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_story_with_an_uploaded_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.media')
            ->call('create')
            ->assertSet('showModal', true)
            ->set('type', 'Interview')
            ->set('outlet', 'Business Today')
            ->set('dateLabel', 'Jan 2027')
            ->set('headline', 'Rethinking laundry in India')
            ->set('url', 'https://example.com/story')
            ->set('imageAlt', 'Anand Dubey on stage')
            ->set('image', UploadedFile::fake()->image('cover.jpg', 600, 800))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $story = Media::sole();

        $this->assertSame('Business Today', $story->outlet);
        $this->assertSame(600, $story->image_width);
        $this->assertSame(800, $story->image_height);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $story->image));
    }

    public function test_image_is_required_when_creating(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.media')
            ->call('create')
            ->set('outlet', 'Business Today')
            ->set('dateLabel', 'Jan 2027')
            ->set('headline', 'Rethinking laundry in India')
            ->set('url', 'https://example.com/story')
            ->set('imageAlt', 'Anand Dubey on stage')
            ->call('save')
            ->assertHasErrors(['image' => 'required'])
            ->assertSet('showModal', true);
    }

    public function test_admin_can_edit_a_story_without_replacing_the_image(): void
    {
        $story = Media::factory()->create(['title' => 'Old headline']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.media')
            ->call('edit', $story->id)
            ->assertSet('headline', 'Old headline')
            ->set('headline', 'New headline')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('New headline', $story->fresh()->title);
        $this->assertSame('images/press/clean-india-journal.webp', $story->fresh()->image);
    }

    public function test_inactive_stories_are_hidden_from_the_press_page(): void
    {
        $visible = Media::factory()->create(['outlet' => 'Visible Times']);
        $hidden = Media::factory()->create(['outlet' => 'Hidden Gazette']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.media')->call('toggleActive', $hidden->id);

        $this->assertFalse($hidden->fresh()->is_active);

        $this->get(route('press'))
            ->assertOk()
            ->assertSee($visible->outlet)
            ->assertDontSee($hidden->outlet);
    }

    public function test_admin_can_filter_and_delete_stories(): void
    {
        $active = Media::factory()->create(['outlet' => 'Active Weekly']);
        $inactive = Media::factory()->inactive()->create(['outlet' => 'Dormant Daily']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.media')
            ->set('status', 'inactive')
            ->assertSee($inactive->outlet)
            ->assertDontSee($active->outlet)
            ->call('delete', $inactive->id);

        $this->assertModelMissing($inactive);
    }
}
