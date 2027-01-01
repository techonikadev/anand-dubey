<x-mail::message>
# New enquiry from the website

**Name:** {{ $enquiry->name }}<br>
**Email:** {{ $enquiry->email }}<br>
@if (filled($enquiry->organisation))
**Organisation:** {{ $enquiry->organisation }}<br>
@endif
**Topic:** {{ $enquiry->topicLabel() }}<br>
**Received:** {{ $enquiry->created_at?->timezone('Asia/Kolkata')->format('j M Y, g:i a') }} IST

<x-mail::panel>
{{ $enquiry->message }}
</x-mail::panel>

Reply to this email to answer {{ $enquiry->name }} directly.

<x-mail::button :url="$adminUrl">
Open enquiries
</x-mail::button>
</x-mail::message>
