<?php

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Dashboard')] class extends Component
{
    /**
     * @return array<int, array{label: string, value: int, hint: string}>
     */
    #[Computed]
    public function stats(): array
    {
        return [
            ['label' => 'Total enquiries', 'value' => Enquiry::count(), 'hint' => 'All time'],
            ['label' => 'Unread', 'value' => Enquiry::unread()->count(), 'hint' => 'Awaiting review'],
            ['label' => 'This week', 'value' => Enquiry::where('created_at', '>=', now()->startOfWeek())->count(), 'hint' => 'Since '.now()->startOfWeek()->format('D, j M')],
            ['label' => 'This month', 'value' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(), 'hint' => now()->format('F Y')],
        ];
    }

    /**
     * @return array<string, array{label: string, count: int, percent: int}>
     */
    #[Computed]
    public function topicBreakdown(): array
    {
        $counts = Enquiry::query()->selectRaw('topic, count(*) as total')->groupBy('topic')->pluck('total', 'topic');
        $total = max(1, $counts->sum());

        return collect(Enquiry::TOPICS)->map(fn (string $label, string $topic): array => [
            'label' => $label,
            'count' => (int) ($counts[$topic] ?? 0),
            'percent' => (int) round(($counts[$topic] ?? 0) / $total * 100),
        ])->all();
    }

    /**
     * @return Collection<int, Enquiry>
     */
    #[Computed]
    public function recentEnquiries(): Collection
    {
        return Enquiry::latest()->limit(6)->get();
    }
};
