<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** FR16 Liên hệ */
class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr16_guest_can_send_contact_message(): void
    {
        $this->get(route('contact'))->assertOk();

        $this->post(route('contact'), [
            'name' => 'An', 'email' => 'an@example.com', 'subject' => 'Hỏi về đăng tin', 'message' => 'Nội dung',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'an@example.com', 'is_read' => false]);
    }

    public function test_fr16_contact_message_is_validated(): void
    {
        $this->post(route('contact'), ['email' => 'not-an-email'])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_fr16_admin_marks_message_as_read(): void
    {
        $message = ContactMessage::create(['name' => 'An', 'email' => 'an@example.com', 'subject' => 'S', 'message' => 'M']);

        $this->actingAs(User::factory()->admin()->create());
        Livewire::test(ManageContactMessages::class)
            ->assertCanSeeTableRecords([$message])
            ->callAction(TestAction::make('markRead')->table($message));

        $this->assertTrue($message->fresh()->is_read);
    }
}
