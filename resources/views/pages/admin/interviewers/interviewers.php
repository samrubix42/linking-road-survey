<?php

use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::admin'), Title('Interviewers')] class extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $password = '';

    public bool $is_active = true;

    public string $flash = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $interviewer = User::interviewers()->findOrFail($id);
        $this->resetValidation();
        $this->editingId = $interviewer->id;
        $this->name = $interviewer->name;
        $this->phone = (string) $interviewer->phone;
        $this->email = (string) $interviewer->email;
        $this->password = '';
        $this->is_active = $interviewer->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->phone = (string) PhoneNumber::normalize($this->phone);
        $this->email = strtolower(trim($this->email));
        $interviewer = $this->editingId ? User::interviewers()->findOrFail($this->editingId) : null;

        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/', Rule::unique('users', 'phone')->ignore($interviewer)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($interviewer)],
            'password' => [$interviewer ? 'nullable' : 'required', 'string', Password::min(6)],
            'is_active' => ['boolean'],
        ], [
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email is already registered.',
        ]);

        $data['email'] = $data['email'] ?: null;
        if (blank($data['password'])) {
            unset($data['password']);
        }

        if ($interviewer) {
            $interviewer->update($data);
            $this->flash = "{$interviewer->name} updated.";
        } else {
            User::create([...$data, 'role' => UserRole::Interviewer]);
            $this->flash = "{$data['name']} added as an interviewer.";
        }

        $this->showForm = false;
        $this->resetForm();
    }

    public function toggle(int $id): void
    {
        $interviewer = User::interviewers()->findOrFail($id);
        $interviewer->update(['is_active' => ! $interviewer->is_active]);
        $this->flash = $interviewer->name.' is now '.($interviewer->is_active ? 'active' : 'inactive').'.';
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'phone', 'email', 'password']);
        $this->is_active = true;
        $this->resetValidation();
    }

    public function render()
    {
        $search = trim($this->search);

        $interviewers = User::interviewers()
            ->withCount([
                'surveyResponses',
                'surveyResponses as today_count' => fn ($query) => $query->where('created_at', '>=', now()->startOfDay()),
            ])
            ->withMax('surveyResponses', 'created_at')
            ->when($this->status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(20);

        $counts = User::interviewers()
            ->selectRaw('COUNT(*) as all_count, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active_count')
            ->first();

        return $this->view(['interviewers' => $interviewers, 'counts' => $counts]);
    }
};
