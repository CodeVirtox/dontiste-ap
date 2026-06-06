<?php

namespace App\Livewire;

use App\Models\Message;
use Livewire\Component;

class ContactForm extends Component
{
    public bool $compact = false;

    public string $name = '';

    public string $phone = '';

    public ?string $email = null;

    public ?string $subject = null;

    public string $message = '';

    public bool $submitted = false;

    public function mount(bool $compact = false): void
    {
        $this->compact = $compact;
    }

    public function submit(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];

        if (! $this->compact) {
            $rules['email'] = ['nullable', 'email', 'max:150'];
            $rules['subject'] = ['required', 'string', 'max:120'];
        }

        $data = $this->validate($rules);

        Message::query()->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'subject' => $data['subject'] ?? 'quick-contact',
            'message' => $data['message'],
            'status' => 'unread',
        ]);

        $this->submitted = true;
        $this->reset(['name', 'phone', 'email', 'subject', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
