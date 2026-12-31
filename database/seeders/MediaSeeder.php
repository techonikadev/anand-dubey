<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Seed the press coverage shown on the home and press pages, newest cover story first.
     */
    public function run(): void
    {
        $stories = [
            ['type' => 'Cover story', 'outlet' => 'CEO India Magazine', 'date_label' => 'Vol 8 · Issue 25', 'title' => 'The visionary behind India’s laundry revolution', 'url' => 'media/ceo-india-magazine-anand-dubey.pdf', 'image' => 'images/gallery/ceo-india-magazine-cover.webp', 'image_width' => 1200, 'image_height' => 1697, 'image_alt' => 'CEO India Magazine cover featuring Anand Dubey'],
            ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date_label' => 'Nov 2025', 'title' => 'Taking charge of sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/', 'image' => 'images/press/clean-india-journal.webp', 'image_width' => 640, 'image_height' => 800, 'image_alt' => 'Anand Dubey at an industrial laundry exhibition stand, from the Clean India Journal interview'],
            ['type' => 'Profile', 'outlet' => 'The Eastern Herald', 'date_label' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://easternherald.com/2026/07/23/anand-dubey-global-icon-of-the-indian-laundry/', 'image' => 'images/press/eastern-herald.webp', 'image_width' => 450, 'image_height' => 600, 'image_alt' => 'Anand Dubey at a laundry equipment factory, featured image from The Eastern Herald profile'],
            ['type' => 'Profile', 'outlet' => 'Karostartup', 'date_label' => '2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry', 'image' => 'images/press/karostartup.webp', 'image_width' => 600, 'image_height' => 800, 'image_alt' => 'Anand Dubey, featured image from the Karostartup profile'],
            ['type' => 'Cover story', 'outlet' => 'Entrepreneur Street', 'date_label' => 'Aug 2026', 'title' => 'The fabric of resilience: from a village dreamer to a global pioneer of India’s laundry revolution', 'url' => 'https://pubhtml5.com/lkbsj/goyc/', 'image' => 'images/press/entrepreneur-street.webp', 'image_width' => 566, 'image_height' => 800, 'image_alt' => 'Entrepreneur Street magazine cover featuring Anand Dubey: The Fabric of Resilience'],
            ['type' => 'Cover story', 'outlet' => 'Hindustan Insider', 'date_label' => 'Issue 18', 'title' => 'Meet the top 12 influential personalities: Anand Kumar Dubey', 'url' => 'https://online.pubhtml5.com/lkbsj/hwox/', 'image' => 'images/press/hindustan-insider.webp', 'image_width' => 339, 'image_height' => 480, 'image_alt' => 'Hindustan Insider magazine cover featuring Anand Kumar Dubey'],
            ['type' => 'Profile', 'outlet' => 'Today News Standard', 'date_label' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.todaynewsstandard.co.in/2026/07/anand-dubey-global-icon-of-indian_084139137.html', 'image' => 'images/press/today-news-standard.webp', 'image_width' => 522, 'image_height' => 392, 'image_alt' => 'Welcome slide for Anand Dubey, featured image from the Today News Standard profile'],
        ];

        foreach ($stories as $index => $story) {
            Media::updateOrCreate(
                ['url' => $story['url']],
                [...$story, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
