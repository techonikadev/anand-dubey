<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\Profile;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed the editable site settings. Existing values are kept so admin edits survive re-seeding.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'tagline', 'label' => 'Tagline', 'group' => 'general', 'type' => 'text', 'value' => Profile::TAGLINE],
            ['key' => 'navudyam_url', 'label' => 'NAVUDYAM website', 'group' => 'general', 'type' => 'url', 'value' => Profile::NAVUDYAM],
            ['key' => 'contact_email', 'label' => 'Contact email', 'group' => 'contact', 'type' => 'email', 'value' => Profile::EMAIL],
            ['key' => 'linkedin_url', 'label' => 'LinkedIn', 'group' => 'social', 'type' => 'url', 'value' => Profile::LINKEDIN],
            ['key' => 'facebook_url', 'label' => 'Facebook', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'instagram_url', 'label' => 'Instagram', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'x_url', 'label' => 'X (Twitter)', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'youtube_url', 'label' => 'YouTube', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'threads_url', 'label' => 'Threads', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'medium_url', 'label' => 'Medium', 'group' => 'social', 'type' => 'url', 'value' => null],
            ['key' => 'wikidata_url', 'label' => 'Wikidata', 'group' => 'profiles', 'type' => 'url', 'value' => null],
            ['key' => 'wikipedia_url', 'label' => 'Wikipedia', 'group' => 'profiles', 'type' => 'url', 'value' => null],
            ['key' => 'crunchbase_url', 'label' => 'Crunchbase', 'group' => 'profiles', 'type' => 'url', 'value' => null],
        ];

        foreach ($settings as $index => $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], [...$setting, 'sort_order' => $index + 1]);
        }

        Setting::flushCache();
    }
}
