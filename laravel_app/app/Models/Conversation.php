<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'visitor_token',
        'public_office_id',
        'tupa_service_id',
        'channel',
        'status',
        'initial_message',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function publicOffice()
    {
        return $this->belongsTo(PublicOffice::class);
    }

    public function tupaService()
    {
        return $this->belongsTo(TupaService::class);
    }

    public function messages()
    {
        return $this->hasMany(ConversationMessage::class);
    }

    public function assignments()
    {
        return $this->hasMany(ConversationAssignment::class);
    }
}
