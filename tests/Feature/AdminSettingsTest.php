<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\Profile;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

    public function test_adding_from_a_group_prefills_the_group_and_url_type(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')
            ->call('create', 'social')
            ->assertSet('group', 'social')
            ->assertSet('type', 'url')
            ->call('create', 'contact')
            ->assertSet('group', 'contact')
            ->assertSet('type', 'text');
    }

    public function test_any_new_social_setting_appears_in_the_footer_and_structured_data(): void
    {
        $this->seed(SettingSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.settings')
            ->call('create', 'social')
            ->set('label', 'Spotify podcast')
            ->set('key', 'spotify_url')
            ->set('value', 'https://open.spotify.com/show/anand')
            ->call('save')
            ->assertHasNoErrors();

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('href="https://open.spotify.com/show/anand"', $html);
        $this->assertStringContainsString('aria-label="Spotify podcast"', $html);
        $this->assertStringContainsString('"https://open.spotify.com/show/anand"', $html);
    }

    public function test_other_profiles_go_to_structured_data_but_not_the_footer(): void
    {
        $this->seed(SettingSeeder::class);
        Setting::where('key', 'wikidata_url')->sole()->update(['value' => 'https://www.wikidata.org/wiki/Q123']);

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringNotContainsString('href="https://www.wikidata.org/wiki/Q123"', $html);
        $this->assertStringContainsString('"https://www.wikidata.org/wiki/Q123"', $html);
    }

    public function test_admin_can_change_their_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user);

        Livewire::test('admin.change-password')
            ->set('currentPassword', 'old-password')
            ->set('password', 'new-secure-password')
            ->set('password_confirmation', 'new-secure-password')
            ->call('updatePassword')
            ->assertHasNoErrors()
            ->assertSet('saved', true)
            ->assertSet('currentPassword', '');

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_password_change_requires_the_current_password_and_a_confirmed_new_one(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user);

        Livewire::test('admin.change-password')
            ->set('currentPassword', 'wrong-password')
            ->set('password', 'new-secure-password')
            ->set('password_confirmation', 'something-else')
            ->call('updatePassword')
            ->assertHasErrors(['currentPassword' => 'current_password', 'password' => 'confirmed'])
            ->set('currentPassword', 'old-password')
            ->set('password', 'short')
            ->set('password_confirmation', 'short')
            ->call('updatePassword')
            ->assertHasErrors(['password']);

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_settings_page_shows_the_password_form(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.settings'))->assertOk()->assertSeeLivewire('admin.change-password')->assertSee('Change password');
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
