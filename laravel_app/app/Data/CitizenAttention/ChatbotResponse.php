<?php

namespace App\Data\CitizenAttention;

class ChatbotResponse
{
    public function __construct(
        public string $message,
        public ?array $office = null,
        public ?array $service = null,
        public array $options = [],
        public array $actionButtons = [],
        public bool $requiresHumanAttention = false,
        public ?int $assignedAreaId = null,
        public float $confidenceScore = 0,
        public ?int $conversationId = null,
        public string $status = 'answered',
    ) {
    }

    public function toArray(): array
    {
        return [
            'message' => $this->message,
            'office' => $this->office,
            'service' => $this->service,
            'options' => $this->options,
            'action_buttons' => $this->actionButtons,
            'requires_human_attention' => $this->requiresHumanAttention,
            'assigned_area_id' => $this->assignedAreaId,
            'confidence_score' => round($this->confidenceScore, 2),
            'conversation_id' => $this->conversationId,
            'status' => $this->status,
        ];
    }
}
