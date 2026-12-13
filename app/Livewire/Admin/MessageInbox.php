<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use Livewire\Component;

/**
 * Staff inbox for messages sent through the Contact page.
 */
class MessageInbox extends Component
{
    public ?int $openId = null;

    public function open(int $id): void
    {
        $this->openId = $this->openId === $id ? null : $id;

        ContactMessage::whereKey($id)->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function delete(int $id): void
    {
        ContactMessage::findOrFail($id)->delete();
        $this->openId = null;
    }

    public function render()
    {
        return view('livewire.admin.message-inbox', [
            'messages' => ContactMessage::latest()->limit(30)->get(),
            'unread' => ContactMessage::whereNull('read_at')->count(),
        ]);
    }
}
