<?php
// app/Models/Message.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_user_id',
        'to_user_id', 
        'subject',
        'content',
        'is_read',
        'is_suspicious',
        'suspicious_keywords',
        'moderation_status',
        'moderator_id',
        'moderated_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_suspicious' => 'boolean',
        'moderated_at' => 'datetime',
    ];

    // Relation avec l'expéditeur
    public function sender()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    // Relation avec le destinataire
    public function receiver()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    // Relation avec le modérateur (NOUVELLE RELATION)
    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    // Scope pour les messages en attente de modération
    public function scopePendingModeration($query)
    {
        return $query->where('moderation_status', 'pending');
    }

    // Scope pour les messages suspects
    public function scopeSuspicious($query)
    {
        return $query->where('is_suspicious', true);
    }

    // Scope pour les messages approuvés
    public function scopeApproved($query)
    {
        return $query->where('moderation_status', 'approved');
    }
}