<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationAssignment extends Model
{
    protected $fillable = ['conversation_id', 'public_office_id', 'assigned_at', 'status', 'notes'];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function publicOffice()
    {
        return $this->belongsTo(PublicOffice::class);
    }
}
