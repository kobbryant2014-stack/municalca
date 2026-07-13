<?php

namespace Tests\Feature;

use App\Models\Conversation;
use Database\Seeders\TupaCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitizenChatbotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(TupaCatalogSeeder::class);
    }

    public function test_it_detects_marriage_as_registro_civil_service(): void
    {
        $response = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero casarme',
            'session_id' => 'test-session',
        ]);

        $response->assertOk()
            ->assertJsonPath('office.name', 'Registro Civil')
            ->assertJsonPath('service.name', 'Matrimonio civil')
            ->assertJsonFragment(['label' => 'Ver requisitos']);
    }

    public function test_it_detects_predial_as_tax_service(): void
    {
        $response = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero pagar mi predial',
            'session_id' => 'test-session',
        ]);

        $response->assertOk()
            ->assertJsonPath('office.name', 'Administración Tributaria')
            ->assertJsonPath('service.name', 'Pago de impuesto predial');
    }

    public function test_it_lists_offices_for_ambiguous_procedure_request(): void
    {
        $response = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero hacer un tramite',
            'session_id' => 'test-session',
        ]);

        $response->assertOk()
            ->assertJsonPath('service', null)
            ->assertJsonFragment(['label' => 'Registro Civil'])
            ->assertJsonFragment(['label' => 'Mesa de Partes']);
    }

    public function test_it_creates_conversation_when_attention_starts(): void
    {
        $summary = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero licencia para mi negocio',
            'session_id' => 'test-session',
        ]);

        $serviceId = $summary->json('service.id');
        $officeId = $summary->json('office.id');

        $response = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero iniciar la atención',
            'session_id' => 'test-session',
            'action' => 'start_attention',
            'service_id' => $serviceId,
            'office_id' => $officeId,
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'pending_assignment')
            ->assertJsonPath('office.name', 'Licencias de Funcionamiento');

        $this->assertDatabaseHas('conversations', [
            'visitor_token' => 'test-session',
            'status' => 'pending_assignment',
            'tupa_service_id' => $serviceId,
        ]);

        $this->assertSame(1, Conversation::first()->assignments()->count());
    }

    public function test_it_does_not_update_another_sessions_conversation(): void
    {
        $existingConversation = Conversation::create([
            'visitor_token' => 'other-session',
            'channel' => 'web_chat',
            'status' => 'pending_assignment',
            'initial_message' => 'Mensaje original',
        ]);

        $response = $this->postJson(route('citizen.chatbot.message'), [
            'message' => 'quiero iniciar la atención',
            'session_id' => 'test-session',
            'action' => 'start_attention',
            'conversation_id' => $existingConversation->id,
        ]);

        $response->assertOk();

        $this->assertNotSame($existingConversation->id, $response->json('conversation_id'));
        $this->assertDatabaseHas('conversations', [
            'id' => $existingConversation->id,
            'visitor_token' => 'other-session',
            'initial_message' => 'Mensaje original',
        ]);
        $this->assertDatabaseHas('conversations', [
            'id' => $response->json('conversation_id'),
            'visitor_token' => 'test-session',
        ]);
    }
}
