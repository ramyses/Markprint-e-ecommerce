<?php

namespace App\Livewire\Store;

use App\Enums\ArtRequestStatus;
use App\Models\ArtRequest;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArtRequestForm extends Component
{
    use WithFileUploads;

    public string $customer_name = '';

    public string $customer_email = '';

    public string $customer_phone = '';

    public string $title = '';

    public string $briefing = '';

    public $reference;

    public function mount(): void
    {
        if ($user = auth()->user()) {
            $this->customer_name = $user->name;
            $this->customer_email = $user->email;
            $this->customer_phone = $user->phone ?? '';
        }
    }

    public function submit(): void
    {
        $data = $this->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'title' => ['required', 'string', 'max:255'],
            'briefing' => ['required', 'string', 'max:5000'],
            'reference' => ['nullable', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:10240'],
        ]);

        $path = null;
        if ($this->reference) {
            $path = $this->reference->store('art-requests/'.now()->format('Y/m'), 'local');
        }

        ArtRequest::query()->create([
            'user_id' => auth()->id(),
            'status' => ArtRequestStatus::New,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'title' => $data['title'],
            'briefing' => $data['briefing'],
            'reference_path' => $path,
        ]);

        session()->flash('status', 'Briefing enviado! Vamos analisar e retornar com o orçamento.');

        $this->reset(['title', 'briefing', 'reference']);
    }

    public function render()
    {
        return view('livewire.store.art-request-form')
            ->layout('layouts.store')
            ->title('Arte sob encomenda — MarkPrint Design');
    }
}
