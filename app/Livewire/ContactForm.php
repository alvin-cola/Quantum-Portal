<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

/**
 * Public contact form. Messages are stored for staff to read in the
 * admin dashboard. Limited to 3 messages per 10 minutes per visitor.
 */
class ContactForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|min:3|max:150',
            'message' => 'required|string|min:10|max:3000',
        ];
    }

    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function send(): void
    {
        $data = $this->validate();

        $key = 'contact|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('message', 'You have sent several messages already. Please try again in a few minutes.');

            return;
        }

        RateLimiter::hit($key, 600);
        ContactMessage::create($data);

        $this->reset('name', 'email', 'subject', 'message');
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
