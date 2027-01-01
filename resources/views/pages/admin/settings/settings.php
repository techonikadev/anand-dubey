<?php

use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Settings')] class extends Component
{
    #[Url(except: '')]
    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $key = '';

    public string $value = '';

    public string $label = '';

    public string $group = 'general';

    public string $type = 'text';

    public int $sortOrder = 0;

    /**
     * Settings grouped by their group key, in display order.
     *
     * @return Collection<string, Collection<int, Setting>>
     */
    #[Computed]
    public function groupedSettings(): Collection
    {
        $groupOrder = array_flip(array_keys(Setting::GROUPS));

        return Setting::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('key', 'like', "%{$this->search}%")
                ->orWhere('label', 'like', "%{$this->search}%")
                ->orWhere('value', 'like', "%{$this->search}%")))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('group')
            ->sortBy(fn (Collection $settings, string $group): int => $groupOrder[$group] ?? PHP_INT_MAX);
    }

    /**
     * Open the add form, pre-filled for a group (social and profile links default to the URL type).
     */
    public function create(string $group = 'general'): void
    {
        $this->resetForm();
        $this->group = array_key_exists($group, Setting::GROUPS) ? $group : 'general';
        $this->type = in_array($this->group, ['social', 'profiles'], true) ? 'url' : 'text';
        $this->sortOrder = (int) Setting::max('sort_order') + 1;
        $this->showModal = true;
    }

    public function edit(int $settingId): void
    {
        $setting = Setting::findOrFail($settingId);

        $this->resetForm();
        $this->editingId = $setting->id;
        $this->key = $setting->key;
        $this->value = (string) $setting->value;
        $this->label = $setting->label;
        $this->group = $setting->group;
        $this->type = $setting->type;
        $this->sortOrder = $setting->sort_order;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'key' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9_.]+$/', Rule::unique('settings', 'key')->ignore($this->editingId)],
            'label' => ['required', 'string', 'max:160'],
            'group' => ['required', Rule::in(array_keys(Setting::GROUPS))],
            'type' => ['required', Rule::in(array_keys(Setting::TYPES))],
            'value' => array_values(array_filter([
                'nullable',
                'string',
                'max:5000',
                $this->type === 'email' ? 'email' : null,
                $this->type === 'url' ? 'url' : null,
            ])),
            'sortOrder' => ['required', 'integer', 'min:0'],
        ], [
            'key.regex' => 'Use lowercase letters, numbers, dots and underscores only.',
        ]);

        $setting = $this->editingId ? Setting::findOrFail($this->editingId) : new Setting;

        $setting->fill([
            'key' => $validated['key'],
            'value' => filled($validated['value']) ? $validated['value'] : null,
            'label' => $validated['label'],
            'group' => $validated['group'],
            'type' => $validated['type'],
            'sort_order' => $validated['sortOrder'],
        ])->save();

        $this->showModal = false;
        $this->resetForm();
        unset($this->groupedSettings);
    }

    public function delete(int $settingId): void
    {
        Setting::findOrFail($settingId)->delete();

        unset($this->groupedSettings);
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'key', 'value', 'label', 'group', 'type', 'sortOrder']);
        $this->resetValidation();
    }
};
