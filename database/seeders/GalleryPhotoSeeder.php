<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GalleryPhotoSeeder extends Seeder
{
    /**
     * Seed the gallery photos. Photos flagged show_on_home also appear in the home page carousel.
     */
    public function run(): void
    {
        $photos = [
            ['image' => 'images/gallery/speaking-laundry-automation.webp', 'alt' => 'Anand Dubey speaking on stage in front of a “Creating the future in laundry automation” slide', 'caption' => 'Creating the future in laundry automation', 'album' => 'events', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-01.webp', 'alt' => 'Anand Dubey speaking on a panel at IIM Udaipur', 'caption' => 'Panel discussion at IIM Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/india-laundry-franchise-summit.webp', 'alt' => 'Anand Dubey on the red carpet at the India Laundry Franchise Summit', 'caption' => 'India Laundry Franchise Summit', 'album' => 'events', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-03.webp', 'alt' => 'Group photo of participants at IIM Udaipur', 'caption' => 'With participants at IIM Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-06.webp', 'alt' => 'Anand Dubey receiving a memento at IIM Udaipur', 'caption' => 'Memento at IIM Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/jensen-china-02.webp', 'alt' => 'Discussing a washer-extractor drum on a factory floor', 'caption' => 'On the factory floor', 'album' => 'factory', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-08.webp', 'alt' => 'Panel of speakers seated at IIM Udaipur', 'caption' => 'Industry panel, IIM Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/jensen-china-07.webp', 'alt' => 'Group walking through a laundry equipment factory', 'caption' => 'Factory walkthrough', 'album' => 'factory', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-04.webp', 'alt' => 'Anand Dubey answering a question in a classroom at IIM Udaipur', 'caption' => 'Answering questions at IIM Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-udaipur-02.webp', 'alt' => 'Anand Dubey at the Indian Institute of Management Udaipur entrance', 'caption' => 'Indian Institute of Management Udaipur', 'album' => 'iim', 'show_on_home' => true],
            ['image' => 'images/gallery/iim-sambalpur-talk.webp', 'alt' => 'Anand Dubey speaking at the Ideas Matter Most talk show, IIM Sambalpur', 'caption' => 'Ideas Matter Most talk show, IIM Sambalpur', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/iim-sambalpur-recognition.webp', 'alt' => 'Anand Dubey receiving a Distinguished Speaker recognition at IIM Sambalpur', 'caption' => 'Distinguished Speaker, IIM Sambalpur', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/als-uclean-seminar-dubai-2025.webp', 'alt' => 'Anand Dubey presenting at the ALS × UClean Seminar 2025 in Dubai', 'caption' => 'ALS × UClean Seminar 2025, Dubai', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/texcare-laundrexnet-panel.webp', 'alt' => 'Anand Dubey with fellow speakers at Texcare Forum India and LaundrexNet', 'caption' => 'Texcare Forum India · LaundrexNet', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/panel-speaker.webp', 'alt' => 'Anand Dubey speaking into a microphone on a panel', 'caption' => 'On the panel', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/alliance-presentation.webp', 'alt' => 'Anand Dubey presenting to laundry entrepreneurs', 'caption' => 'Presenting to laundry entrepreneurs', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/wealth-investors-2024.webp', 'alt' => 'Anand Dubey holding a recognition at Wealth Investors 2024', 'caption' => 'Wealth Investors 2024', 'album' => 'events', 'show_on_home' => false],
            ['image' => 'images/gallery/softwash-launch.webp', 'alt' => 'Anand Dubey with the team at the SoftWash laundromat launch', 'caption' => 'SoftWash laundromat launch', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/laundromat-machines.webp', 'alt' => 'Anand Dubey with partners beside stacked washers in a new laundromat', 'caption' => 'Inside a new laundromat', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/laundromat-launch.webp', 'alt' => 'Opening ceremony of a laundromat store with garlands and balloons', 'caption' => 'Laundromat store opening', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/mr-blue-launch.webp', 'alt' => 'Anand Dubey at the launch of a Mr. Blue laundry and dry cleaning store', 'caption' => 'Mr. Blue store launch', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/primus-laundromat.webp', 'alt' => 'Anand Dubey at a Primus Laundromat stand', 'caption' => 'Primus Laundromat', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/expo-team.webp', 'alt' => 'Anand Dubey with the team at a Speed Queen and Alliance Laundry Systems expo stand', 'caption' => 'Expo stand with the team', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/speed-queen-stand.webp', 'alt' => 'Anand Dubey at a Speed Queen laundry equipment stand', 'caption' => 'Speed Queen stand', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/industrial-laundry-stand.webp', 'alt' => 'Anand Dubey at an industrial laundry exhibition stand', 'caption' => 'Industrial laundry exhibition', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/operator-training.webp', 'alt' => 'Anand Dubey with laundry operators after a training session', 'caption' => 'Operator training', 'album' => 'industry', 'show_on_home' => false],
            ['image' => 'images/gallery/iim-udaipur-09.webp', 'alt' => 'Participant asking a question during a session at IIM Udaipur', 'caption' => 'Q&A session, IIM Udaipur', 'album' => 'iim', 'show_on_home' => false],
            ['image' => 'images/gallery/iim-udaipur-05.webp', 'alt' => 'Classroom session in progress at IIM Udaipur', 'caption' => 'In the classroom, IIM Udaipur', 'album' => 'iim', 'show_on_home' => false],
            ['image' => 'images/gallery/iim-udaipur-07.webp', 'alt' => 'Lecture hall at IIM Udaipur during a leadership programme session', 'caption' => 'Leadership programme, IIM Udaipur', 'album' => 'iim', 'show_on_home' => false],
            ['image' => 'images/gallery/iim-udaipur-10.webp', 'alt' => 'Audience seated in the lecture hall at IIM Udaipur', 'caption' => 'Lecture hall, IIM Udaipur', 'album' => 'iim', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-factory-visit.webp', 'alt' => 'Anand Dubey outside a laundry equipment factory', 'caption' => 'Factory visit', 'album' => 'factory', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-china-09.webp', 'alt' => 'Anand Dubey with a colleague at a factory reception in China', 'caption' => 'Factory welcome, China', 'album' => 'factory', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-china-10.webp', 'alt' => 'Anand Dubey with the factory team at reception', 'caption' => 'With the factory team', 'album' => 'factory', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-china-04.webp', 'alt' => 'Anand Dubey in discussion with engineers on the factory floor', 'caption' => 'Discussion on the factory floor', 'album' => 'factory', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-china-05.webp', 'alt' => 'Production hall of a laundry equipment factory', 'caption' => 'Production hall tour', 'album' => 'factory', 'show_on_home' => false],
            ['image' => 'images/gallery/jensen-china-06.webp', 'alt' => 'Walking through the machining area of a laundry equipment factory', 'caption' => 'Machining area', 'album' => 'factory', 'show_on_home' => false],
        ];

        foreach ($photos as $index => $photo) {
            GalleryPhoto::updateOrCreate(
                ['image' => $photo['image']],
                [...$photo, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
