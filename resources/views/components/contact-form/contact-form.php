<?php

use App\Mail\NewEnquiryReceived;
use App\Models\Enquiry;
use App\Support\Profile;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('required|email|max:190')]
    public string $email = '';

    #[Validate('nullable|string|max:160')]
    public string $organisation = '';

    #[Validate('required|in:speaking,media,industry,collaboration,other')]
    public string $topic = 'speaking';

    #[Validate('required|string|min:10|max:2000')]
    public string $message = '';

    public bool $sent = false;

    public function send(): void
    {
        $enquiry = $this->validate();

        $this->notifyOwner(Enquiry::create($enquiry));

        $this->reset('name', 'email', 'organisation', 'message');
        $this->topic = 'speaking';
        $this->sent = true;
    }

    /**
     * Email the enquiry to MAIL_NOTIFICATION_ADDRESS. A mail failure is logged but never
     * loses the enquiry, which is already saved and visible in Admin > Enquiries.
     */
    private function notifyOwner(Enquiry $enquiry): void
    {
        $recipients = array_filter(array_map('trim', explode(',', (string) config('mail.notification_address'))));

        try {
            Mail::to($recipients ?: Profile::email())->send(new NewEnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    public function startOver(): void
    {
        $this->sent = false;
    }
};
