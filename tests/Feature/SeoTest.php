<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function indexablePages(): array
    {
        return [
            'home' => ['/', 'home', 'WebPage'],
            'about' => ['/about', 'about', 'ProfilePage'],
            'press' => ['/press', 'press', 'CollectionPage'],
            'gallery' => ['/gallery', 'gallery', 'ImageGallery'],
            'certificates' => ['/certificates', 'certificates', 'CollectionPage'],
            'contact' => ['/contact', 'contact', 'ContactPage'],
        ];
    }

    public function test_pages_link_existing_favicon_assets(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (['favicon.ico', 'favicon-96x96.png', 'apple-touch-icon.png', 'site.webmanifest'] as $file) {
            $this->assertStringContainsString('href="'.asset($file).'"', $html);
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(0, filesize(public_path($file)));
        }
    }

    #[DataProvider('indexablePages')]
    public function test_pages_render_unique_meta_canonical_and_structured_data(string $path, string $route, string $pageType): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<title>'));
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<link rel="canonical" href="'.route($route).'">', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow', $html);
        $this->assertStringContainsString('<meta property="og:image" content="http', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);

        $graph = $this->jsonLdGraph($html);
        $types = array_column($graph, '@type');

        $this->assertContains('Person', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains($pageType, $types);

        $person = collect($graph)->firstWhere('@type', 'Person');
        $this->assertSame('Anand Dubey', $person['name']);
        $this->assertSame(route('home').'#person', $person['@id']);
    }

    public function test_titles_and_descriptions_are_unique_across_pages(): void
    {
        $pages = collect(self::indexablePages())->map(function (array $page): array {
            $html = $this->get($page[0])->getContent();
            preg_match('/<title>(.*?)<\/title>/', $html, $title);
            preg_match('/<meta name="description" content="(.*?)">/', $html, $description);

            return ['title' => $title[1], 'description' => $description[1]];
        });

        $this->assertCount(6, $pages->pluck('title')->unique());
        $this->assertCount(6, $pages->pluck('description')->unique());
    }

    public function test_certificates_page_exposes_an_item_list_of_credentials(): void
    {
        $graph = $this->jsonLdGraph($this->get('/certificates')->getContent());
        $list = collect($graph)->firstWhere('@type', 'ItemList');

        $this->assertSame(7, $list['numberOfItems']);
        $this->assertSame('EducationalOccupationalCredential', $list['itemListElement'][0]['item']['@type']);
    }

    public function test_home_structured_data_does_not_mention_the_current_employer(): void
    {
        $person = collect($this->jsonLdGraph($this->get('/')->getContent()))->firstWhere('@type', 'Person');

        $this->assertArrayNotHasKey('worksFor', $person);
    }

    public function test_public_pages_never_tell_search_engines_not_to_index_or_follow(): void
    {
        foreach (array_column(self::indexablePages(), 0) as $path) {
            $this->get($path)->assertOk()->assertDontSee('noindex', false)->assertDontSee('nofollow', false);
        }
    }

    public function test_admin_login_page_is_noindex(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_robots_txt_allows_public_pages_blocks_admin_and_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Allow: /')
            ->assertSee('Disallow: /admin')
            ->assertDontSee('Disallow: /'."\n", false)
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_sitemap_lists_public_pages_only(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $locations = [];

        foreach ($xml->url as $url) {
            $locations[] = (string) $url->loc;
        }

        $this->assertSame([route('home'), route('about'), route('press'), route('gallery'), route('certificates'), route('contact')], $locations);
    }

    public function test_llms_txt_summarises_the_site_for_ai_assistants(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Anand Dubey')
            ->assertSee('Country Head – India & South Asia', false)
            ->assertSee(route('certificates'))
            ->assertSee('Global Excellence Award for Visionary Business Leadership');
    }

    public function test_about_page_marks_up_its_questions_as_faq_page(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();
        $faq = collect($this->jsonLdGraph($html))->firstWhere('@type', 'FAQPage');

        $this->assertCount(count(Profile::questions()), $faq['mainEntity']);
        $this->assertSame('Which Anand Dubey is this website about?', $faq['mainEntity'][1]['name']);

        foreach (Profile::questions() as $item) {
            $this->assertStringContainsString(e($item['question']), $html);
        }
    }

    public function test_person_entity_disambiguates_and_leads_with_the_three_areas_of_expertise(): void
    {
        $person = collect($this->jsonLdGraph($this->get('/about')->getContent()))->firstWhere('@type', 'Person');

        $this->assertSame(['Anand Kumar Dubey'], $person['alternateName']);
        $this->assertSame(['Commercial laundry', 'Traditional industries', 'Leadership and mentoring'], array_slice($person['knowsAbout'], 0, 3));
    }

    public function test_person_same_as_includes_social_links_saved_in_settings_without_duplicates(): void
    {
        Setting::where('key', 'youtube_url')->firstOrFail()->update(['value' => 'https://www.youtube.com/@ananddubey']);
        Setting::where('key', 'linkedin_url')->firstOrFail()->update(['value' => 'https://www.linkedin.com/in/anand-dubey-829aa7148']);

        $person = collect($this->jsonLdGraph($this->get('/')->getContent()))->firstWhere('@type', 'Person');

        $this->assertSame([
            'https://www.linkedin.com/in/anand-dubey-829aa7148/',
            'https://www.youtube.com/@ananddubey',
        ], $person['sameAs']);
    }

    public function test_llms_txt_lists_expertise_questions_and_alternate_name(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('Also published as: Anand Kumar Dubey')
            ->assertSee('## Areas of expertise')
            ->assertSee('- Traditional industries: Fresh thinking', false)
            ->assertSee('### Which Anand Dubey is this website about?');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function jsonLdGraph(string $html): array
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

        $data = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $data['@context']);

        return $data['@graph'];
    }
}
