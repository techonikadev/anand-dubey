<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->layoutData(['seo' => Seo::page('home')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $home = route('home');

        return [
            'pageUrl' => $home,
            'homeUrl' => $home,
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),

            'quote' => Profile::story()['quotes'][0],
            'bigIdeaQuote' => 'The next big business idea may already exist around us. We just need to look at it differently.',
            'gallery' => Profile::gallery(),
            'albums' => Profile::galleryAlbums(),
            'press' => collect(Profile::media())->unique('outlet')->take(4)->values()->all(),
            'coverStory' => Profile::media()[0] ?? null,
            'articles' => array_slice(Profile::media(), 1),

            'expertise' => [
                ['title' => 'Commercial laundry', 'body' => 'Retail, commercial, industrial and sustainable laundry, and the future of the Indian laundry ecosystem.'],
                ['title' => 'Traditional industries', 'body' => 'Fresh thinking for the everyday businesses that serve millions, and the opportunities hidden inside them.'],
                ['title' => 'Leadership & mentoring', 'body' => 'Entrepreneurship, lifelong learning and helping young minds look beyond conventional careers, plus education and mentorship for students from small towns and rural India through NAVUDYAM.'],
            ],
        ];
    }
};
