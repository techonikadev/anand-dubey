<?php

/*
|--------------------------------------------------------------------------
| SEO, AEO & GEO configuration
|--------------------------------------------------------------------------
|
| The single place for every page's meta data (title, description, share
| image, schema.org page type) and the Person entity that search engines
| and AI assistants use to identify Anand Dubey. Page components call
| App\Support\Seo::page('<route name>') to build their meta tags.
|
*/

return [

    'site_name' => 'Anand Dubey',

    'site_description' => 'Official website of Anand Dubey: commercial laundry, traditional businesses and mentorship.',

    'locale' => 'en_IN',

    'language' => 'en-IN',

    'default_image' => 'images/og/anand-dubey.jpg',

    'default_image_alt' => 'Anand Dubey, arms crossed, inside an industrial laundry',

    /*
    | Per-page meta, keyed by route name.
    | Optional keys: image, image_alt, page_type (schema.org WebPage subtype),
    | og_type, with_employer (mention JENSEN in the Person entity).
    */
    'pages' => [

        'home' => [
            'title' => 'Anand Dubey | Commercial Laundry, Traditional Businesses, Mentorship',
            'description' => 'Commercial laundry, traditional businesses and mentorship: helping build India’s organised laundry sector since 2014. Explore his journey, expertise and press coverage.',
            'with_employer' => false,
        ],

        'about' => [
            'title' => 'About Anand Dubey | From Navodaya to the World',
            'description' => 'From a Navodaya school in rural Uttar Pradesh to Country Head, India and South Asia at JENSEN Group. Read the story behind his laundry industry career.',
            'breadcrumb' => 'About',
            'page_type' => 'ProfilePage',
            'og_type' => 'profile',
            'image' => 'images/pages/about-portrait.webp',
            'image_alt' => 'Anand Dubey in a traditional shawl, thoughtful portrait',
        ],

        'press' => [
            'title' => 'Anand Dubey in the Press | Covers, Interviews, Profiles',
            'description' => 'Cover stories in CEO India Magazine, Entrepreneur Street and Hindustan Insider, plus interviews on India’s laundry industry. Read every feature here.',
            'breadcrumb' => 'Press',
            'page_type' => 'CollectionPage',
            'image' => 'images/gallery/ceo-india-magazine-cover.webp',
            'image_alt' => 'CEO India Magazine cover featuring Anand Dubey',
        ],

        'gallery' => [
            'title' => 'Anand Dubey Photo Gallery | Events, Launches and IIM',
            'description' => 'Photos from IIM Sambalpur and IIM Udaipur, laundromat launches, laundry expos and factory visits across Anand Dubey’s career. Browse the full collection.',
            'breadcrumb' => 'Gallery',
            'page_type' => 'ImageGallery',
            'image' => 'images/pages/gallery-hero.webp',
            'image_alt' => 'Anand Dubey lighting the ceremonial lamp at an IIM Sambalpur event',
        ],

        'certificates' => [
            'title' => 'Certificates and Awards | Anand Dubey',
            'description' => 'See the 2026 Global Excellence Award for Visionary Business Leadership, the IIM Sambalpur Distinguished Speaker honour and a decade of industry recognitions.',
            'breadcrumb' => 'Certificates',
            'page_type' => 'CollectionPage',
            'image' => 'images/pages/certificates-hero.webp',
            'image_alt' => 'Anand Dubey receiving a Distinguished Speaker recognition on stage at IIM Sambalpur',
        ],

        'contact' => [
            'title' => 'Invite Anand Dubey to Speak | Contact and Media',
            'description' => 'Planning a conference, campus session or podcast? Invite Anand Dubey to talk about traditional industries, laundry and entrepreneurship. Send your enquiry.',
            'breadcrumb' => 'Contact',
            'page_type' => 'ContactPage',
            'image' => 'images/pages/contact-hero.webp',
            'image_alt' => 'Anand Dubey in conversation on stage at the Ideas Matter Most talk show, IIM Sambalpur',
        ],

    ],

    /*
    | The Person entity shared by every page's structured data.
    */
    'person' => [
        'name' => 'Anand Dubey',
        'alternate_names' => ['Anand Kumar Dubey'],
        'given_name' => 'Anand',
        'family_name' => 'Dubey',
        'image' => 'images/gallery/portrait-studio.webp',
        'description' => 'Anand Dubey is an Indian business leader working across commercial laundry, traditional businesses and mentorship. He has worked in India’s laundry industry since 2014 and today serves as Country Head, India and South Asia at JENSEN Group.',
        'description_without_employer' => 'Anand Dubey is an Indian business leader working across commercial laundry, traditional businesses and mentorship who has helped build India’s organised laundry industry since 2014.',
        'disambiguating_description' => 'Indian commercial laundry leader, traditional businesses advisor and mentor from Bhadohi, Uttar Pradesh.',
        'job_title' => 'Country Head, India and South Asia',
        'employer' => ['name' => 'JENSEN Group', 'url' => 'https://www.jensen-group.com/'],
        'nationality' => 'India',
        'birth_place' => 'Purebadal, Bhadohi, Uttar Pradesh, India',
        'alumni_of' => [
            ['type' => 'EducationalOrganization', 'name' => 'Jawahar Navodaya Vidyalaya, Gyanpur, Bhadohi'],
            ['type' => 'CollegeOrUniversity', 'name' => 'Indian Institute of Management Udaipur', 'url' => 'https://www.iimu.ac.in/'],
        ],
        'knows_about' => [
            'Commercial laundry',
            'Traditional industries',
            'Leadership and mentoring',
            'Laundry industry',
            'Industrial laundry',
            'Retail laundry and laundromats',
            'Laundry franchising',
            'Sustainable laundry',
            'Entrepreneurship',
            'Mentorship',
            'Business leadership',
            'Sales and channel development',
        ],
        /*
        | Profiles that are about him. The social URLs saved in Admin > Settings
        | are added automatically; list any other profile (Wikidata, Crunchbase,
        | a speaker bureau page…) here.
        */
        'same_as' => [
            'https://www.linkedin.com/in/anand-dubey-829aa7148/',
        ],
    ],

];
