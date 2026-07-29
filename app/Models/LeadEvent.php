<?php

namespace App\Models;

use App\Enums\LeadEventStatus;
use App\Enums\LeadEventType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'user_id',
        'type',
        'title',
        'notes',
        'scheduled_at',
        'reminder_at',
        'status',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => LeadEventType::class,
            'status' => LeadEventStatus::class,
            'scheduled_at' => 'datetime',
            'reminder_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
