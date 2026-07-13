<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotQueryLog extends Model
{
    protected $fillable = [
        'session_id',
        'conversation_id',
        'public_office_id',
        'tupa_service_id',
        'query',
        'response_summary',
        'confidence_score',
        'requires_human_attention',
        'ip_hash',
        'user_agent_hash',
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'requires_human_attention' => 'boolean',
    ];
}
