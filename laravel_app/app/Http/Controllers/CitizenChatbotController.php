<?php

namespace App\Http\Controllers;

use App\Services\CitizenAttention\ChatbotRoutingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class CitizenChatbotController extends Controller
{
    public function __invoke(Request $request, ChatbotRoutingService $routingService): JsonResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
            'session_id' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9._:-]+$/'],
            'action' => ['nullable', 'string', Rule::in([
                'back_to_offices',
                'office_services',
                'service_summary',
                'requirements',
                'cost',
                'deadline',
                'start_attention',
                'human_help',
            ])],
            'office_id' => ['nullable', 'integer', 'exists:public_offices,id'],
            'service_id' => ['nullable', 'integer', 'exists:tupa_services,id'],
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
        ]);

        try {
            return response()->json($routingService->respond($data, $request)->toArray());
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'En este momento no puedo procesar la consulta. Puedes intentar nuevamente o comunicarte con Mesa de Partes.',
                'office' => null,
                'service' => null,
                'options' => [],
                'action_buttons' => [
                    ['label' => 'Ver oficinas', 'action' => 'back_to_offices'],
                ],
                'requires_human_attention' => true,
                'assigned_area_id' => null,
                'confidence_score' => 0,
                'conversation_id' => null,
                'status' => 'error',
            ], 500);
        }
    }
}
