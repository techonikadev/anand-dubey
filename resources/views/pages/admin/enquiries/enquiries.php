<?php

use App\Models\Enquiry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('Enquiries')] class extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: '')]
    public string $topic = '';

    #[Url(except: null)]
    public ?int $selected = null;

    public function mount(): void
    {
        if ($this->selected !== null) {
            $this->select($this->selected);
        }
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'topic'], true)) {
            $this->resetPage();
        }
    }

    /**
     * @return LengthAwarePaginator<int, Enquiry>
     */
    #[Computed]
    public function enquiries(): LengthAwarePaginator
    {
        return Enquiry::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('organisation', 'like', "%{$this->search}%")
                ->orWhere('message', 'like', "%{$this->search}%")))
            ->when($this->status === 'unread', fn ($query) => $query->unread())
            ->when($this->status === 'read', fn ($query) => $query->whereNotNull('read_at'))
            ->when(array_key_exists($this->topic, Enquiry::TOPICS), fn ($query) => $query->where('topic', $this->topic))
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function selectedEnquiry(): ?Enquiry
    {
        return $this->selected ? Enquiry::find($this->selected) : null;
    }

    public function select(int $enquiryId): void
    {
        $enquiry = Enquiry::find($enquiryId);

        if ($enquiry === null) {
            $this->selected = null;

            return;
        }

        if ($enquiry->isUnread()) {
            $enquiry->update(['read_at' => now()]);
        }

        $this->selected = $enquiry->id;
        unset($this->selectedEnquiry);
    }

    public function closeSelected(): void
    {
        $this->selected = null;
    }

    public function toggleRead(int $enquiryId): void
    {
        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update(['read_at' => $enquiry->isUnread() ? now() : null]);

        unset($this->selectedEnquiry);
    }

    public function markAllRead(): void
    {
        Enquiry::unread()->update(['read_at' => now()]);
    }

    public function delete(int $enquiryId): void
    {
        Enquiry::whereKey($enquiryId)->delete();

        if ($this->selected === $enquiryId) {
            $this->selected = null;
        }
    }
};
