<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'status', 'priority', 'user_id', 'reporter_name',
        'agent_id', 'asset_id', 'rating', 'rating_comment', 'request_date',
        'work_date', 'rating_kepuasan', 'rating_respon', 'rating_kualitas',
        'category', 'phone_number', 'token', 'department',
    ];

    protected static function booted()
    {
        static::creating(function ($ticket) {
            $ticket->token = \Illuminate\Support\Str::random(32);
        });
    }

    public function getReporterDisplayNameAttribute(): string
    {
        return $this->reporter_name
            ?: ($this->reporter?->name ?? '-');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }
}