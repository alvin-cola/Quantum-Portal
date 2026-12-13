<?php

namespace Tests\Feature;

use App\Livewire\Admin\MessageInbox;
use App\Livewire\ContactForm;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_renders_the_form(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Get in touch')
            ->assertSeeLivewire(ContactForm::class);
    }

    public function test_visitor_can_send_a_message(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('subject', 'Partnership idea')
            ->set('message', 'We would like to discuss a partnership with your team.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSee('Your message has been sent');

        $this->assertDatabaseHas('contact_messages', ['email' => 'jane@example.com', 'subject' => 'Partnership idea']);
    }

    public function test_contact_form_validates_input(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', '')
            ->set('email', 'not-an-email')
            ->set('subject', 'Hi')
            ->set('message', 'short')
            ->call('send')
            ->assertHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_staff_can_read_and_delete_messages(): void
    {
        $this->actingAs(User::factory()->create());
        $message = ContactMessage::factory()->create(['subject' => 'Question about membership']);

        Livewire::test(MessageInbox::class)
            ->assertSee('Question about membership')
            ->assertSee('1 new')
            ->call('open', $message->id)
            ->assertSee($message->message);

        $this->assertNotNull($message->fresh()->read_at);

        Livewire::test(MessageInbox::class)->call('delete', $message->id);
        $this->assertSame(0, ContactMessage::count());
    }
}
