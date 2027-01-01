<?php

namespace App\Support;

use App\Models\GalleryPhoto;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * Shared profile content used by both home page variants.
 *
 * Story content is taken from the CEO India Magazine cover story
 * (Vol 8, Issue 25), stored at public/media/ceo-india-magazine-anand-dubey.pdf.
 */
class Profile
{
    public const MAGAZINE_PDF = 'media/ceo-india-magazine-anand-dubey.pdf';

    public const LINKEDIN = 'https://www.linkedin.com/in/anand-dubey-829aa7148/';

    public const EMAIL = 'connect@theananddubey.com';

    public const NAVUDYAM = 'https://navudyam.com/';

    public const PORTRAIT = 'images/gallery/portrait-studio.webp';

    public const TAGLINE = 'Traditional Industries. Extraordinary Possibilities.';

    /**
     * The one-paragraph bio, shared with the structured data in config/seo.php.
     */
    public static function summary(): string
    {
        return config('seo.person.description');
    }

    /**
     * Contact email, editable in Admin > Settings.
     */
    public static function email(): string
    {
        return Setting::get('contact_email', self::EMAIL);
    }

    /**
     * LinkedIn profile URL, editable in Admin > Settings.
     */
    public static function linkedin(): string
    {
        return Setting::get('linkedin_url', self::LINKEDIN);
    }

    /**
     * NAVUDYAM website URL, editable in Admin > Settings.
     */
    public static function navudyam(): string
    {
        return Setting::get('navudyam_url', self::NAVUDYAM);
    }

    /**
     * Site tagline, editable in Admin > Settings.
     */
    public static function tagline(): string
    {
        return Setting::get('tagline', self::TAGLINE);
    }

    /**
     * Social profiles shown as icons in the footer: every filled setting in the "social" group,
     * in display order. The platform (which icon to draw) is the key without its "_url" suffix.
     *
     * @return list<array{platform: string, label: string, url: string}>
     */
    public static function socialLinks(): array
    {
        $profiles = collect(Setting::filledInGroup('social'))->map(fn (array $setting): array => [
            'platform' => Str::before($setting['key'], '_url'),
            'label' => $setting['label'],
            'url' => $setting['value'],
        ]);

        if (! $profiles->contains('platform', 'linkedin')) {
            $profiles->push(['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => self::linkedin()]);
        }

        return $profiles->values()->all();
    }

    /**
     * Profile URLs given only to search engines and AI assistants (the "profiles" settings group).
     *
     * @return list<string>
     */
    public static function otherProfiles(): array
    {
        return array_column(Setting::filledInGroup('profiles'), 'value');
    }

    /**
     * Header links used by every page (the home header adds its own Contact link).
     *
     * @return array<string, string>
     */
    public static function navigation(): array
    {
        $home = route('home');

        return [
            'About Anand' => route('about'),
            'Expertise' => $home.'#expertise',
            'Press' => route('press'),
            'Gallery' => route('gallery'),
            'Certificates' => route('certificates'),
            'NAVUDYAM' => self::navudyam(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function footerLinks(): array
    {
        $home = route('home');

        return [
            'Home' => $home,
            'About' => route('about'),
            'Expertise' => $home.'#expertise',
            'Press' => route('press'),
            'Gallery' => route('gallery'),
            'Certificates' => route('certificates'),
            'NAVUDYAM' => self::navudyam(),
            'Contact' => route('contact'),
        ];
    }

    /**
     * "At a glance" facts about Anand Dubey.
     *
     * @return array<string, string>
     */
    public static function facts(): array
    {
        return [
            'Current role' => 'Country Head – India & South Asia, JENSEN Group',
            'Previously' => 'Alliance Laundry Systems — first employee in India (2014–2025)',
            'Laundry industry' => 'Since 2014',
            'Countries explored' => '33',
            'Expertise' => 'Retail, commercial, industrial & sustainable laundry',
            'Education' => 'JNV Gyanpur · MBA · CXO Global Leadership, IIM Udaipur',
        ];
    }

    /**
     * @return list<string>
     */
    public static function brands(): array
    {
        return ['d line', 'Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'JENSEN'];
    }

    /**
     * @return array{intro: string, roots: list<array{when: string, title: string, body: string}>, values: list<array{word: string, meaning: string}>, quotes: list<string>, vision: string, advice: string}
     */
    public static function story(): array
    {
        return [
            'intro' => 'From a farming family in a small Uttar Pradesh village to becoming one of the most trusted voices in India’s laundry industry.',
            'roots' => [
                ['when' => 'Roots', 'title' => 'Purebadal, Bhadohi', 'body' => 'Grew up in a farming family in Purebadal, a small village in Uttar Pradesh’s Bhadohi district, where higher education was rare.'],
                ['when' => '1991', 'title' => 'Jawahar Navodaya Vidyalaya', 'body' => 'Became the first student from his region to qualify for JNV — schooling that taught resilience, discipline and adaptability.'],
                ['when' => 'MBA', 'title' => 'First MBA in his community', 'body' => 'Became the first MBA graduate from his community, then spent nearly a decade climbing the corporate ladder.'],
                ['when' => '2014', 'title' => 'Purpose over security', 'body' => 'Left a stable corporate path for India’s largely unorganised laundry industry — when it was still roadside ironing shops and premium dry cleaners.'],
            ],
            'values' => [
                ['word' => 'Sansaadhan', 'meaning' => 'Making the best use of whatever resources you have.'],
                ['word' => 'Sangharsh', 'meaning' => 'Understanding that struggle refines your character.'],
                ['word' => 'Sahanseelata', 'meaning' => 'Developing the resilience to endure difficult situations.'],
            ],
            'quotes' => [
                'Where others saw an ordinary service, I saw an industry waiting to be built.',
                'Network is Net Worth.',
                'Your background is not your limitation. It’s your foundation.',
            ],
            'vision' => 'The future belongs to centralized, automated, technology-driven laundry operations — with AI, robotics and data analytics playing an increasingly important role.',
            'advice' => 'True leadership is measured not by how far you go alone, but by how many people you help grow along the journey.',
        ];
    }

    /**
     * Active photos for the home page carousel.
     *
     * @return list<array{id: int, src: string, alt: string, caption: string, album: string}>
     */
    public static function gallery(): array
    {
        return GalleryPhoto::active()->where('show_on_home', true)->ordered()->get()
            ->map(fn (GalleryPhoto $photo): array => $photo->toCard())
            ->all();
    }

    /**
     * Every active photo for the gallery page.
     *
     * @return list<array{id: int, src: string, alt: string, caption: string, album: string}>
     */
    public static function fullGallery(): array
    {
        return GalleryPhoto::active()->ordered()->get()
            ->map(fn (GalleryPhoto $photo): array => $photo->toCard())
            ->all();
    }

    /**
     * Album filters for the gallery page.
     *
     * @return array<string, string>
     */
    public static function fullGalleryAlbums(): array
    {
        return ['all' => 'All', ...GalleryPhoto::ALBUMS];
    }

    /**
     * Album filters for the home carousel: only albums that have a home photo.
     *
     * @return array<string, string>
     */
    public static function galleryAlbums(): array
    {
        $albums = collect(self::gallery())->pluck('album')->unique()->all();

        return ['all' => 'All', ...collect(GalleryPhoto::ALBUMS)->only($albums)->all()];
    }

    /**
     * Active press coverage in display order; the first entry is the lead cover story.
     *
     * @return list<array{id: int, type: string, outlet: string, date: string, title: string, url: string, image: string, imageWidth: int, imageHeight: int, imageAlt: string}>
     */
    public static function media(): array
    {
        return Media::active()->ordered()->get()
            ->map(fn (Media $item): array => $item->toCard())
            ->all();
    }

    /**
     * Awards, speaker recognitions and training certificates, newest first.
     *
     * Images live in public/images/certificates as {slug}-800.webp and {slug}-1600.webp.
     *
     * @return list<array{slug: string, category: string, title: string, recognition: string, issuer: string, event: string, date: string, dateLabel: string, location: string, description: string, width: int, height: int, alt: string}>
     */
    public static function certificates(): array
    {
        return [
            [
                'slug' => 'iim-sambalpur-distinguished-speaker-2026',
                'category' => 'speaking',
                'title' => 'Distinguished Speaker, Ideas Matter Most',
                'recognition' => 'Certificate of Recognition',
                'issuer' => 'Indian Institute of Management Sambalpur',
                'event' => 'Ideas Matter Most 2026',
                'date' => '2026-11-28',
                'dateLabel' => '28–29 November 2026',
                'location' => 'IIM Sambalpur, Odisha',
                'description' => 'Recognised as a Distinguished Speaker for sharing his views on “The Next Big Idea — Building What the World Needs Next”.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'IIM Sambalpur Certificate of Recognition presented to Anand Dubey as a Distinguished Speaker at Ideas Matter Most, November 2026',
            ],
            [
                'slug' => 'navodayan-business-meet-2026',
                'category' => 'speaking',
                'title' => 'Delegate, 11th Navodayan Business Meet',
                'recognition' => 'Delegate memento',
                'issuer' => 'Navodaya Council of Entrepreneurs',
                'event' => '11th Navodayan Business Meet — “Creating Connections, Building Bridges Together”',
                'date' => '2026-10-04',
                'dateLabel' => '4 October 2026',
                'location' => 'Novotel, Gomti Nagar, Lucknow',
                'description' => 'Took part as a delegate in the business meet that connects Jawahar Navodaya Vidyalaya alumni entrepreneurs and professionals.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'Framed memento from the 11th Navodayan Business Meet, organised by the Navodaya Council of Entrepreneurs in Lucknow, October 2026',
            ],
            [
                'slug' => 'global-excellence-award-2026',
                'category' => 'award',
                'title' => 'Global Excellence Award for Visionary Business Leadership',
                'recognition' => 'Award',
                'issuer' => 'Brands Accord',
                'event' => 'Global Excellence Awards 2026 (media partner: CEO India Magazine)',
                'date' => '2026',
                'dateLabel' => '2026',
                'location' => 'India',
                'description' => 'Awarded in the Visionary Business Leadership category for his role in building India’s organised laundry industry.',
                'width' => 1132,
                'height' => 1600,
                'alt' => 'Brands Accord Global Excellence Awards 2026 certificate awarding Anand Dubey in the Visionary Business Leadership category',
            ],
            [
                'slug' => 'nlp-elite-sales-strategy-2022',
                'category' => 'learning',
                'title' => 'NLP Certified Elite Sales & Strategy Program',
                'recognition' => 'Certificate of Achievement',
                'issuer' => 'NLP Limited',
                'event' => 'Elite Sales & Strategy Program, sponsored by Alliance Laundry Systems',
                'date' => '2022-07-19',
                'dateLabel' => '19–20 July 2022',
                'location' => 'India',
                'description' => 'Completed the two-day NLP Certified Elite Sales & Strategy Program.',
                'width' => 902,
                'height' => 636,
                'alt' => 'NLP Limited Certificate of Achievement for Anand Dubey, NLP Certified Elite Sales and Strategy Program, July 2022',
            ],
            [
                'slug' => 'texcare-laundrexnet-speaker-2018',
                'category' => 'speaking',
                'title' => 'Speaker, Conference on Laundry, Dry-Cleaning & Textile Care',
                'recognition' => 'Certificate of Appreciation',
                'issuer' => 'Texcare Forum India & LaundrexNet',
                'event' => 'Texcare Forum India · LaundrexNet 2018',
                'date' => '2018-01-20',
                'dateLabel' => '20 January 2018',
                'location' => 'Bombay Exhibition Centre, Mumbai',
                'description' => 'Spoke at India’s conference on laundry, dry-cleaning and textile care as Regional Sales Manager, Alliance Laundry Systems.',
                'width' => 1600,
                'height' => 1200,
                'alt' => 'Texcare Forum India and LaundrexNet Certificate of Appreciation to speaker Anand Dubey, Mumbai, January 2018',
            ],
            [
                'slug' => 'clean-india-laundrexnet-speaker-2017',
                'category' => 'speaking',
                'title' => 'Speaker at LaundrexNet, Clean India Technology Week',
                'recognition' => 'Certificate of Appreciation',
                'issuer' => 'Clean India Journal',
                'event' => 'Clean India Technology Week 2017 · LaundrexNet',
                'date' => '2017-01-18',
                'dateLabel' => '18–20 January 2017',
                'location' => 'HITEX Exhibition Centre, Hyderabad',
                'description' => 'Recognised as a speaker at LaundrexNet while Regional Manager, Alliance Laundry Systems.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'Clean India Journal Certificate of Appreciation to Anand Dubey, speaker at LaundrexNet, Hyderabad, January 2017',
            ],
            [
                'slug' => 'kohler-focus-adventure-2014',
                'category' => 'learning',
                'title' => 'Teambuilding, Leadership & Innovation Challenge',
                'recognition' => 'Certificate of Achievement',
                'issuer' => 'Focus Adventure for KOHLER',
                'event' => 'KOHLER “Accelerate 10 Billion” programme',
                'date' => '2014-07-11',
                'dateLabel' => '11 July 2014',
                'location' => 'India',
                'description' => 'Completed KOHLER’s Accelerate 10 Billion leadership, innovation and teambuilding challenge.',
                'width' => 1600,
                'height' => 1200,
                'alt' => 'Focus Adventure Certificate of Achievement awarded to Anand Dubey for the KOHLER Accelerate 10 Billion challenge, July 2014',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function certificateCategories(): array
    {
        return ['all' => 'All', 'award' => 'Awards', 'speaking' => 'Speaking', 'learning' => 'Learning'];
    }

    /**
     * His three areas of expertise, shown on the home and About pages, in the FAQ and in /llms.txt.
     *
     * @return list<array{title: string, body: string}>
     */
    public static function expertise(): array
    {
        return [
            ['title' => 'Commercial laundry', 'body' => 'Retail, commercial, industrial and sustainable laundry, and the future of the Indian laundry ecosystem.'],
            ['title' => 'Traditional industries', 'body' => 'Fresh thinking for the everyday businesses that serve millions, and the opportunities hidden inside them.'],
            ['title' => 'Leadership & mentoring', 'body' => 'Entrepreneurship, lifelong learning and helping young minds look beyond conventional careers, plus education and mentorship for students from small towns and rural India through NAVUDYAM.'],
        ];
    }

    /**
     * Self-contained answers to the questions people (and AI assistants) ask about Anand Dubey.
     *
     * Shown on the About page, marked up as FAQPage and repeated in /llms.txt, so every
     * surface gives the same facts. Each answer names him in full so it can be quoted alone.
     *
     * @return list<array{question: string, answer: string}>
     */
    public static function questions(): array
    {
        return [
            ['question' => 'Who is Anand Dubey?', 'answer' => self::summary().' He grew up in Purebadal, Bhadohi, and studied at Jawahar Navodaya Vidyalaya, Gyanpur.'],
            ['question' => 'Which Anand Dubey is this website about?', 'answer' => 'This is the official website of Anand Dubey (also published as Anand Kumar Dubey), the Indian laundry industry leader from Bhadohi, Uttar Pradesh, who was Alliance Laundry Systems’ first employee in India and is now Country Head – India & South Asia at JENSEN Group. He is a different person from others who share the name.'],
            ['question' => 'What are Anand Dubey’s areas of expertise?', 'answer' => 'Anand Dubey works across three areas. Commercial laundry: retail, commercial, industrial and sustainable laundry, and the future of the Indian laundry ecosystem. Traditional industries: fresh thinking for the everyday businesses that serve millions, and the opportunities hidden inside them. Leadership and mentoring: entrepreneurship, lifelong learning and mentorship for students from small towns and rural India through NAVUDYAM.'],
            ['question' => 'What does Anand Dubey do at JENSEN Group?', 'answer' => 'Since June 2025 Anand Dubey has been Country Head – India & South Asia at JENSEN Group, leading its industrial laundry business for hospitality, healthcare and institutional customers.'],
            ['question' => 'What did Anand Dubey do at Alliance Laundry Systems?', 'answer' => 'Anand Dubey joined Alliance Laundry Systems in 2014 as its first employee in India and worked there until 2025. He helped build India’s organised retail and commercial laundry sector, from early self-service laundromats to franchise brands such as UClean.'],
            ['question' => 'Where is Anand Dubey from?', 'answer' => 'Anand Dubey is from Purebadal, a farming village in the Bhadohi district of Uttar Pradesh, India. In 1991 he became the first student from his region to qualify for Jawahar Navodaya Vidyalaya.'],
            ['question' => 'Where did Anand Dubey study?', 'answer' => 'Anand Dubey studied at Jawahar Navodaya Vidyalaya, Gyanpur, Bhadohi, and became the first MBA graduate from his community. In his forties he returned to formal education through the CXO Global Leadership programme at IIM Udaipur.'],
            ['question' => 'What awards has Anand Dubey received?', 'answer' => 'Anand Dubey received the 2026 Global Excellence Award for Visionary Business Leadership from Brands Accord, and was recognised as a Distinguished Speaker at IIM Sambalpur’s Ideas Matter Most in November 2026. Earlier he spoke at LaundrexNet and Texcare Forum India.'],
            ['question' => 'What does Anand Dubey speak about?', 'answer' => 'Anand Dubey speaks about opportunities in traditional industries, the transformation of India’s laundry sector, careers beyond conventional choices, leadership and lifelong learning. His flagship keynote is “The Next Big Idea May Be Hiding in Plain Sight”.'],
            ['question' => 'What is NAVUDYAM?', 'answer' => 'NAVUDYAM (Learn. Connect. Grow.) is Anand Dubey’s initiative to connect professionals, educators and entrepreneurs with young people from small towns and rural India.'],
            ['question' => 'How can I invite Anand Dubey to speak?', 'answer' => 'Send an invitation through the contact page on theananddubey.com with your event, audience and preferred date.'],
        ];
    }

    /**
     * FAQPage structured data built from the same questions shown on the page.
     *
     * @return array<string, mixed>
     */
    public static function questionsSchema(string $pageUrl): array
    {
        return [
            '@type' => 'FAQPage',
            '@id' => $pageUrl.'#faq',
            'about' => ['@id' => Seo::personId()],
            'mainEntity' => collect(self::questions())->map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
            ])->all(),
        ];
    }

    /**
     * Signature keynotes event organisers can choose from.
     *
     * @return list<array{title: string, summary: string, audience: string}>
     */
    public static function speakingTopics(): array
    {
        return [
            ['title' => 'The Next Big Idea May Be Hiding in Plain Sight', 'summary' => 'Discovering extraordinary opportunities in ordinary businesses.', 'audience' => 'Entrepreneurs · MBA students · Business conferences'],
            ['title' => 'Beyond Steam & Dreams', 'summary' => 'How laundry is turning from an everyday chore into a modern business ecosystem.', 'audience' => 'Industry associations · Investors · Hospitality'],
            ['title' => 'Beyond the Bell', 'summary' => 'Helping young minds discover careers and entrepreneurship beyond the conventional choices.', 'audience' => 'Schools · Navodaya students · Colleges'],
            ['title' => 'From Rural Roots to Global Boardrooms', 'summary' => 'A personal journey of education, ambition, resilience and leadership.', 'audience' => 'Educational institutions · Leadership events'],
            ['title' => 'Becoming a Student Again at 45', 'summary' => 'Why reinvention, curiosity and learning should never have an age limit.', 'audience' => 'Corporate professionals · Executive education'],
            ['title' => 'Traditional Businesses in a Digital World', 'summary' => 'Why the future belongs to those who apply technology to real-world problems.', 'audience' => 'Business schools · Entrepreneurship summits · MSMEs'],
        ];
    }
}
