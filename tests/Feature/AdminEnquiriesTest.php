<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminEnquiriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_the_enquiry(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Priya Sharma')
            ->set('email', 'priya@example.com')
            ->set('topic', 'media')
            ->set('message', 'Would love to have Anand on our podcast.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('enquiries', ['email' => 'priya@example.com', 'topic' => 'media', 'read_at' => null]);
    }

    public function test_dashboard_shows_stats_and_recent_enquiries(): void
    {
        Enquiry::factory()->count(2)->create();
        Enquiry::factory()->read()->create(['name' => 'Rahul Verma']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeLivewire('pages::admin.dashboard')
            ->assertSee('Recent enquiries')
            ->assertSee('Rahul Verma');
    }

    public function test_enquiries_can_be_filtered_by_status_and_searched(): void
    {
        $unread = Enquiry::factory()->create(['name' => 'Meera Iyer']);
        $read = Enquiry::factory()->read()->create(['name' => 'Kabir Malhotra']);

        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.enquiries')
            ->assertSee($unread->name)
            ->assertSee($read->name)
            ->set('status', 'unread')
            ->assertSee($unread->name)
            ->assertDontSee($read->name)
            ->set('status', 'all')
            ->set('search', 'Kabir Malhotra')
            ->assertSee($read->name)
            ->assertDontSee($unread->name);
    }

    public function test_opening_an_enquiry_marks_it_read_and_it_can_be_toggled(): void
    {
        $enquiry = Enquiry::factory()->create(['message' => 'Keynote invitation for March.']);

        $this->actingAs(User::factory()->create());

        $component = Livewire::test('pages::admin.enquiries')
            ->call('select', $enquiry->id)
            ->assertSee('Keynote invitation for March.');

        $this->assertNotNull($enquiry->fresh()->read_at);

        $component->call('toggleRead', $enquiry->id);

        $this->assertNull($enquiry->fresh()->read_at);
    }

    public function test_enquiry_can_be_deleted(): void
    {
        $enquiry = Enquiry::factory()->create();

        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.enquiries')
            ->call('select', $enquiry->id)
            ->call('delete', $enquiry->id)
            ->assertSet('selected', null);

        $this->assertModelMissing($enquiry);
    }

    public function test_mark_all_read_clears_unread_enquiries(): void
    {
        Enquiry::factory()->count(3)->create();

        $this->actingAs(User::factory()->create());

        Livewire::test('pages::admin.enquiries')->call('markAllRead');

        $this->assertSame(0, Enquiry::unread()->count());
    }
}
