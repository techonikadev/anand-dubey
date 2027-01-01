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

            'expertise' => Profile::expertise(),
        ];
    }
};
