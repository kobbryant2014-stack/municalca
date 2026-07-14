<?php

namespace App\Services\CitizenAttention;

use App\Data\CitizenAttention\ChatbotResponse;
use App\Models\ChatbotQueryLog;
use App\Models\Conversation;
use App\Models\PublicOffice;
use App\Models\TupaService;
use App\Services\Tupa\TupaServiceSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ChatbotRoutingService
{
    public function __construct(private readonly TupaServiceSearchService $searchService) {}

    public function respond(array $payload, Request $request): ChatbotResponse
    {
        $message = trim((string) Arr::get($payload, 'message', ''));
        $sessionId = (string) Arr::get($payload, 'session_id', 'web-visitor');
        $action = Arr::get($payload, 'action');
        $service = $this->serviceFromPayload($payload);
        $office = $this->officeFromPayload($payload);

        $response = match ($action) {
            'back_to_offices' => $this->mainOfficesResponse(),
            'office_services' => $office ? $this->officeServicesResponse($office) : $this->mainOfficesResponse(),
            'service_summary' => $service ? $this->serviceSummaryResponse($service) : $this->notFoundResponse(),
            'requirements' => $service ? $this->requirementsResponse($service) : $this->notFoundResponse(),
            'cost' => $service ? $this->costResponse($service) : $this->notFoundResponse(),
            'deadline' => $service ? $this->deadlineResponse($service) : $this->notFoundResponse(),
            'start_attention', 'human_help' => $this->startAttentionResponse($message, $sessionId, $service, $office, $payload),
            default => $this->intentResponse($message),
        };

        $this->logQuery($response, $message !== '' ? $message : ($action ?? 'chatbot_action'), $sessionId, $request);

        return $response;
    }

    private function intentResponse(string $message): ChatbotResponse
    {
        if ($message === '') {
            return $this->mainOfficesResponse();
        }

        $officeResult = $this->searchService->findOfficeByQuery($message);

        if ($this->asksForOfficeServices($message) && $officeResult && $officeResult['score'] >= 18) {
            return $this->officeServicesResponse($officeResult['office'], $this->searchService->confidenceFromScore($officeResult['score']));
        }

        $services = $this->searchService->findServicesByIntent($message, 3);
        $bestService = $services->first();

        if ($bestService && $bestService->search_score >= 26) {
            return $this->serviceSummaryResponse($bestService, $this->searchService->confidenceFromScore($bestService->search_score));
        }

        if ($this->isAmbiguousProcedureQuestion($message)) {
            if ($officeResult && $officeResult['score'] >= 18) {
                return $this->officeServicesResponse($officeResult['office'], $this->searchService->confidenceFromScore($officeResult['score']));
            }

            return $this->mainOfficesResponse();
        }

        if ($officeResult && $officeResult['score'] >= 18) {
            return $this->officeServicesResponse($officeResult['office'], $this->searchService->confidenceFromScore($officeResult['score']));
        }

        return $this->notFoundResponse();
    }

    private function mainOfficesResponse(): ChatbotResponse
    {
        $offices = $this->searchService->publicOffices();

        $message = "Puedo orientarte por oficina de atención.\n\nElige el tema de tu trámite:";

        return new ChatbotResponse(
            message: $message,
            options: $offices->pluck('name')->all(),
            actionButtons: $offices->map(fn (PublicOffice $office) => [
                'label' => $office->name,
                'action' => 'office_services',
                'office_id' => $office->id,
            ])->values()->all(),
            confidenceScore: 0.72,
        );
    }

    private function officeServicesResponse(PublicOffice $office, float $confidence = 0.86): ChatbotResponse
    {
        $services = $this->searchService->servicesByOffice($office);
        $lines = $services
            ->values()
            ->map(fn (TupaService $service, int $index) => ($index + 1).'. '.$service->name.'.')
            ->implode("\n");

        $message = "Estos son los principales servicios de {$office->name}:\n\n{$lines}\n\nIndícame cuál trámite deseas realizar y te mostraré un resumen, requisitos, costo, plazo y canal de atención.";

        if ($this->searchService->hasMoreServices($office)) {
            $message .= "\n\nTengo más trámites disponibles. ¿Deseas ver más?";
        }

        return new ChatbotResponse(
            message: $message,
            office: $this->searchService->summarizeOffice($office),
            options: $services->pluck('name')->all(),
            actionButtons: $services->map(fn (TupaService $service) => [
                'label' => $service->name,
                'action' => 'service_summary',
                'service_id' => $service->id,
                'office_id' => $office->id,
            ])->push([
                'label' => 'Volver a oficinas',
                'action' => 'back_to_offices',
            ])->values()->all(),
            assignedAreaId: $office->id,
            confidenceScore: $confidence,
        );
    }

    private function serviceSummaryResponse(TupaService $service, float $confidence = 0.9): ChatbotResponse
    {
        $office = $service->publicOffice;
        $summary = $service->summary ?: 'Este trámite está registrado en el catálogo TUPA vigente y requiere revisión de la oficina responsable.';
        $term = $service->term_days ? $service->term_days.' día(s) hábil(es)' : 'según TUPA vigente';
        $fee = $service->fee_amount !== null ? 'S/ '.$service->fee_amount : 'según derecho de tramitación registrado';
        $channel = $service->channel_summary ?: 'Mesa de Partes, canal virtual o atención presencial, según corresponda.';
        $responsibleOffice = $service->responsible_office ?: $office->name;

        $message = "El trámite pertenece a {$office->name}.\n\nResumen:\n- Trámite: {$service->name}.\n- Orientación: {$summary}\n- Oficina responsable: {$responsibleOffice}.\n- Canal de atención: {$channel}\n- Plazo: {$term}.\n- Pago: {$fee}.";

        if ($service->requires_normative_validation) {
            $message .= "\n\nEste procedimiento requiere validación normativa antes de confirmar requisitos o costos.";
        }

        $message .= "\n\n¿Qué deseas hacer ahora?";

        return new ChatbotResponse(
            message: $message,
            office: $this->searchService->summarizeOffice($office),
            service: $this->searchService->summarizeService($service),
            options: ['Ver requisitos', 'Ver costo', 'Ver plazo', 'Iniciar atención'],
            actionButtons: $this->serviceActionButtons($service),
            requiresHumanAttention: $service->requires_normative_validation,
            assignedAreaId: $office->id,
            confidenceScore: $confidence,
        );
    }

    private function requirementsResponse(TupaService $service): ChatbotResponse
    {
        $requirements = $service->requirements()->limit(5)->pluck('description')->values();

        $body = $requirements->isEmpty()
            ? 'No hay requisitos detallados registrados todavía. Puedo derivarte a la oficina responsable para validarlo.'
            : $requirements->map(fn (string $requirement, int $index) => ($index + 1).'. '.$requirement)->implode("\n");

        $message = "Requisitos resumidos para {$service->name}:\n\n{$body}\n\nSi necesitas confirmar requisitos completos, inicia la atención con la oficina responsable.";

        return new ChatbotResponse(
            message: $message,
            office: $this->searchService->summarizeOffice($service->publicOffice),
            service: $this->searchService->summarizeService($service),
            actionButtons: $this->serviceActionButtons($service),
            assignedAreaId: $service->publicOffice?->id,
            confidenceScore: 0.88,
        );
    }

    private function costResponse(TupaService $service): ChatbotResponse
    {
        $fees = $service->fees()->get();

        if ($fees->isNotEmpty()) {
            $cost = $fees->map(function ($fee) {
                $amount = $fee->amount !== null ? 'S/ '.$fee->amount : 'según TUPA vigente';

                return '- '.$fee->concept.': '.$amount;
            })->implode("\n");
        } else {
            $cost = $service->fee_amount !== null ? 'S/ '.$service->fee_amount : 'según derecho de tramitación registrado';
        }

        return new ChatbotResponse(
            message: "Costo orientativo para {$service->name}:\n\n{$cost}\n\nEl monto debe validarse con el TUPA vigente antes del pago.",
            office: $this->searchService->summarizeOffice($service->publicOffice),
            service: $this->searchService->summarizeService($service),
            actionButtons: $this->serviceActionButtons($service),
            assignedAreaId: $service->publicOffice?->id,
            confidenceScore: 0.86,
        );
    }

    private function deadlineResponse(TupaService $service): ChatbotResponse
    {
        $deadline = $service->term_days ? $service->term_days.' día(s) hábil(es)' : 'según TUPA vigente';

        return new ChatbotResponse(
            message: "Plazo de atención para {$service->name}:\n\n{$deadline}.\n\nEl plazo puede variar si el expediente requiere subsanación o validación adicional.",
            office: $this->searchService->summarizeOffice($service->publicOffice),
            service: $this->searchService->summarizeService($service),
            actionButtons: $this->serviceActionButtons($service),
            assignedAreaId: $service->publicOffice?->id,
            confidenceScore: 0.86,
        );
    }

    private function startAttentionResponse(string $message, string $sessionId, ?TupaService $service, ?PublicOffice $office, array $payload): ChatbotResponse
    {
        $office ??= $service?->publicOffice ?? $this->mesaDePartesOffice();
        $requiresClassification = ! $service && (! $office || $office->slug === 'mesa-de-partes');
        $status = $requiresClassification ? 'requires_classification' : 'pending_assignment';

        $conversation = DB::transaction(function () use ($message, $sessionId, $service, $office, $status, $payload, $requiresClassification) {
            $conversation = $this->conversationForSession($payload, $sessionId);
            $conversationData = [
                'visitor_token' => $sessionId,
                'public_office_id' => $office?->id,
                'tupa_service_id' => $service?->id,
                'channel' => 'web_chat',
                'status' => $status,
                'initial_message' => $message ?: ($service ? 'Solicitud de atención: '.$service->name : 'Solicitud de atención municipal'),
                'meta' => [
                    'source' => 'public_chatbot',
                    'requires_classification' => $requiresClassification,
                ],
            ];

            if ($conversation) {
                $conversation->update($conversationData);
            } else {
                $conversation = Conversation::create($conversationData);
            }

            $conversation->assignments()->create([
                'public_office_id' => $office?->id,
                'assigned_at' => now(),
                'status' => 'active',
                'notes' => $requiresClassification ? 'Requiere clasificación por Mesa de Partes.' : 'Asignación automática desde chatbot web.',
            ]);

            $conversation->messages()->create([
                'sender_type' => 'visitor',
                'body' => $message ?: 'Deseo iniciar atención municipal.',
            ]);

            return $conversation;
        });

        $officeName = $office?->name ?? 'Mesa de Partes';
        $serviceName = $service?->name ? " sobre {$service->name}" : '';
        $confirmation = "Tu consulta{$serviceName} será derivada a {$officeName}. Un funcionario podrá revisar tu caso y continuar la atención.";

        $conversation->messages()->create([
            'sender_type' => 'bot',
            'body' => $confirmation,
        ]);

        return new ChatbotResponse(
            message: $confirmation,
            office: $office ? $this->searchService->summarizeOffice($office) : null,
            service: $service ? $this->searchService->summarizeService($service) : null,
            actionButtons: [[
                'label' => 'Volver a oficinas',
                'action' => 'back_to_offices',
            ]],
            requiresHumanAttention: true,
            assignedAreaId: $office?->id,
            confidenceScore: $service || $office ? 0.9 : 0.45,
            conversationId: $conversation->id,
            status: $conversation->status,
        );
    }

    private function notFoundResponse(): ChatbotResponse
    {
        $mesaDePartes = $this->mesaDePartesOffice();

        return new ChatbotResponse(
            message: 'No encontré un trámite exacto con ese nombre. Puedo derivarte a Mesa de Partes o ayudarte a buscar por oficina.',
            office: $mesaDePartes ? $this->searchService->summarizeOffice($mesaDePartes) : null,
            actionButtons: array_values(array_filter([
                $mesaDePartes ? [
                    'label' => 'Hablar con Mesa de Partes',
                    'action' => 'start_attention',
                    'office_id' => $mesaDePartes->id,
                ] : null,
                [
                    'label' => 'Ver oficinas',
                    'action' => 'back_to_offices',
                ],
            ])),
            requiresHumanAttention: true,
            assignedAreaId: $mesaDePartes?->id,
            confidenceScore: 0.35,
            status: 'requires_classification',
        );
    }

    private function serviceActionButtons(TupaService $service): array
    {
        return [
            ['label' => 'Ver requisitos', 'action' => 'requirements', 'service_id' => $service->id, 'office_id' => $service->public_office_id],
            ['label' => 'Ver costo', 'action' => 'cost', 'service_id' => $service->id, 'office_id' => $service->public_office_id],
            ['label' => 'Ver plazo', 'action' => 'deadline', 'service_id' => $service->id, 'office_id' => $service->public_office_id],
            ['label' => 'Iniciar atención', 'action' => 'start_attention', 'service_id' => $service->id, 'office_id' => $service->public_office_id],
            ['label' => 'Hablar con funcionario', 'action' => 'human_help', 'service_id' => $service->id, 'office_id' => $service->public_office_id],
            ['label' => 'Volver a oficinas', 'action' => 'back_to_offices'],
        ];
    }

    private function conversationForSession(array $payload, string $sessionId): ?Conversation
    {
        $conversationId = Arr::get($payload, 'conversation_id');

        if (! $conversationId) {
            return null;
        }

        return Conversation::query()
            ->whereKey($conversationId)
            ->where('visitor_token', $sessionId)
            ->first();
    }

    private function serviceFromPayload(array $payload): ?TupaService
    {
        $serviceId = Arr::get($payload, 'service_id');

        return $serviceId
            ? TupaService::with(['publicOffice', 'requirements', 'fees'])->where('status', 'active')->find($serviceId)
            : null;
    }

    private function officeFromPayload(array $payload): ?PublicOffice
    {
        $officeId = Arr::get($payload, 'office_id');

        return $officeId
            ? PublicOffice::where('is_active', true)->where('public_attention', true)->find($officeId)
            : null;
    }

    private function mesaDePartesOffice(): ?PublicOffice
    {
        return PublicOffice::query()
            ->where('slug', 'mesa-de-partes')
            ->orWhere('name', 'like', '%Mesa de Partes%')
            ->orderBy('sort_order')
            ->first();
    }

    private function isAmbiguousProcedureQuestion(string $message): bool
    {
        $normalized = $this->searchService->normalize($message);

        foreach (['tramite', 'tramites', 'servicio', 'servicios', 'requisito', 'requisitos', 'costo', 'plazo', 'atencion'] as $needle) {
            if (str_contains($normalized, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function asksForOfficeServices(string $message): bool
    {
        $normalized = $this->searchService->normalize($message);

        foreach (['que tramites', 'tramites hay', 'que servicios', 'servicios hay', 'lista de tramites'] as $needle) {
            if (str_contains($normalized, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function logQuery(ChatbotResponse $response, string $query, string $sessionId, Request $request): void
    {
        ChatbotQueryLog::create([
            'session_id' => $sessionId,
            'conversation_id' => $response->conversationId,
            'public_office_id' => $response->office['id'] ?? null,
            'tupa_service_id' => $response->service['id'] ?? null,
            'query' => mb_substr($query, 0, 2000),
            'response_summary' => mb_substr($response->message, 0, 1000),
            'confidence_score' => $response->confidenceScore,
            'requires_human_attention' => $response->requiresHumanAttention,
            'ip_hash' => $request->ip() ? hash('sha256', $request->ip()) : null,
            'user_agent_hash' => $request->userAgent() ? hash('sha256', $request->userAgent()) : null,
        ]);
    }
}
