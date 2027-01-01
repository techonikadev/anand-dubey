<?php

namespace Tests\Feature;

use App\Mail\NewEnquiryReceived;
use App\Models\Enquiry;
use App\Support\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_renders_profile_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire('pages::home')
            ->assertSeeLivewire('contact-form')
            ->assertSee('Traditional industries')
            ->assertSee('The next big business idea may already exist around us. We just need to look at it differently.')
            ->assertSee('images/gallery/iim-sambalpur-recognition.webp')
            ->assertSee('extraordinary possibilities')
            ->assertSee('images/home-hero-1920.webp')
            ->assertSee('images/home-hero-1024.webp')
            ->assertSee('As featured on')
            ->assertSee('CEO India Magazine')
            ->assertSee('What I Do')
            ->assertSee('id="expertise"', false)
            ->assertSee('id="press"', false)
            ->assertSee('In The Press')
            ->assertSee('The visionary behind India’s laundry revolution')
            ->assertSee('Read the cover story')
            ->assertSee('Featured Stories')
            ->assertSee('id="gallery"', false)
            ->assertSee('id="contact"', false)
            ->assertSee('images/gallery/portrait-studio.webp')
            ->assertSee('contact-dialog-title')
            ->assertSee('Back to top');
    }

    public function test_home_page_shows_each_press_story_with_its_featured_image(): void
    {
        $response = $this->get('/')->assertOk()->assertSee('Featured Stories');

        foreach (array_slice(Profile::media(), 1) as $article) {
            $response->assertSee($article['image'], false)
                ->assertSee($article['outlet']);

            $this->assertFileExists(public_path($article['image']));
        }
    }

    public function test_home_page_focuses_on_laundry_expertise_without_highlighting_jensen(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('JENSEN')
            ->assertDontSee('Jensen')
            ->assertDontSee('jensen-group.com', false);
    }

    public function test_about_page_renders_story_and_questions(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSeeLivewire('pages::about')
            ->assertSee('About Anand Dubey')
            ->assertSee('href="https://navudyam.com/"', false)
            ->assertSee('id="about"', false)
            ->assertSee('id="story"', false)
            ->assertSee('id="faq"', false)
            ->assertSee('From Navodaya to the world')
            ->assertSee('भ्रमण से भ्रम दूर होता है।')
            ->assertDontSee('Three chapters')
            ->assertSee('At a glance')
            ->assertSee('Purebadal, Bhadohi')
            ->assertSee('Who is Anand Dubey?')
            ->assertSee(route('contact'), false);
    }

    public function test_contact_form_requires_valid_input(): void
    {
        Livewire::test('contact-form')
            ->set('email', 'not-an-email')
            ->call('send')
            ->assertHasErrors(['name' => 'required', 'email' => 'email', 'message' => 'required'])
            ->assertSet('sent', false);
    }

    public function test_contact_form_accepts_a_valid_enquiry(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('topic', 'speaking')
            ->set('message', 'We would like to invite Anand to speak at our summit.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '');

        $this->assertDatabaseHas('enquiries', ['email' => 'priya@example.com', 'topic' => 'speaking']);
    }

    public function test_contact_form_emails_the_enquiry_to_the_notification_address(): void
    {
        Mail::fake();
        config(['mail.notification_address' => 'owner@example.com, team@example.com']);

        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('topic', 'media')
            ->set('message', 'We would like to record a podcast episode with Anand.')
            ->call('send')
            ->assertSet('sent', true);

        Mail::assertSent(NewEnquiryReceived::class, function (NewEnquiryReceived $mail): bool {
            return $mail->hasTo('owner@example.com')
                && $mail->hasTo('team@example.com')
                && $mail->hasReplyTo('priya@example.com')
                && $mail->enquiry->topic === 'media';
        });
    }

    public function test_contact_form_falls_back_to_the_contact_email_when_no_notification_address_is_set(): void
    {
        Mail::fake();
        config(['mail.notification_address' => null]);

        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('message', 'We would like to invite Anand to speak at our summit.')
            ->call('send');

        Mail::assertSent(NewEnquiryReceived::class, fn (NewEnquiryReceived $mail): bool => $mail->hasTo(Profile::email()));
    }

    public function test_enquiry_is_kept_when_the_notification_email_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('message', 'We would like to invite Anand to speak at our summit.')
            ->call('send')
            ->assertSet('sent', true);

        $this->assertDatabaseHas('enquiries', ['email' => 'priya@example.com']);
    }

    public function test_new_enquiry_email_shows_the_enquiry_details(): void
    {
        $enquiry = Enquiry::factory()->create(['name' => 'Priya Shah', 'organisation' => 'IIM Sambalpur', 'message' => 'Keynote invitation for March.']);

        (new NewEnquiryReceived($enquiry))
            ->assertSeeInHtml('Priya Shah')
            ->assertSeeInHtml('IIM Sambalpur')
            ->assertSeeInHtml('Keynote invitation for March.')
            ->assertSeeInHtml(route('admin.enquiries'));
    }
}
