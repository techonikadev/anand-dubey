<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\Profile;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_settings(): void
    {
        $this->get(route('admin.settings'))->assertRedirect(route('admin.login'));
    }

    public function test_seeder_stores_the_current_contact_and_social_values(): void
    {
        $this->seed(SettingSeeder::class);

        $this->assertSame(Profile::EMAIL, Setting::get('contact_email'));
        $this->assertSame(Profile::LINKEDIN, Setting::get('linkedin_url'));
        $this->assertNull(Setting::get('facebook_url'));
    }

    public function test_reseeding_keeps_admin_edits(): void
    {
        Setting::factory()->create(['key' => 'contact_email', 'value' => 'hello@example.com']);

        $this->seed(SettingSeeder::class);

        $this->assertSame('hello@example.com', Setting::get('contact_email'));
    }

    public function test_admin_can_add_a_setting(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')
            ->call('create')
            ->assertSet('showModal', true)
            ->set('label', 'Phone number')
            ->set('key', 'contact_phone')
            ->set('group', 'contact')
            ->set('value', '+91 98765 43210')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false)
            ->assertSee('contact_phone');

        $this->assertSame('+91 98765 43210', Setting::get('contact_phone'));
    }

    public function test_keys_must_be_unique_and_well_formed(): void
    {
        Setting::factory()->create(['key' => 'contact_email']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')
            ->call('create')
            ->set('label', 'Duplicate')
            ->set('key', 'contact_email')
            ->call('save')
            ->assertHasErrors(['key' => 'unique'])
            ->set('key', 'Bad Key!')
            ->call('save')
            ->assertHasErrors(['key' => 'regex'])
            ->assertSet('showModal', true);
    }

    public function test_url_settings_must_hold_a_url(): void
    {
        $setting = Setting::factory()->create(['key' => 'youtube_url', 'type' => 'url', 'value' => null]);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')
            ->call('edit', $setting->id)
            ->set('value', 'not a url')
            ->call('save')
            ->assertHasErrors(['value' => 'url']);
    }

    public function test_edited_settings_show_on_the_website(): void
    {
        $this->seed(SettingSeeder::class);
        $this->actingAs(User::factory()->create());

        $email = Setting::where('key', 'contact_email')->sole();
        $facebook = Setting::where('key', 'facebook_url')->sole();

        Livewire::test('pages::admin.settings')
            ->call('edit', $email->id)
            ->set('value', 'speaking@example.com')
            ->call('save')
            ->call('edit', $facebook->id)
            ->set('value', 'https://facebook.com/ananddubey')
            ->call('save')
            ->assertHasNoErrors();

        $this->get(route('contact'))->assertSee('mailto:speaking@example.com', false);
        $this->get(route('home'))->assertSee('href="https://facebook.com/ananddubey"', false);
    }

    public function test_deleted_settings_fall_back_to_the_built_in_value(): void
    {
        $setting = Setting::factory()->create(['key' => 'contact_email', 'value' => 'old@example.com']);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')->call('delete', $setting->id);

        $this->assertModelMissing($setting);
        $this->assertSame(Profile::EMAIL, Profile::email());
    }
}
