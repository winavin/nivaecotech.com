<?php

namespace App\Models;

use App\Enums\LeadPriority;
use App\Enums\LeadTemperature;
use App\Observers\LeadObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Chat\Models\ChatRoom;

#[ObservedBy(LeadObserver::class)]
class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'client_business_id',
        'client_contact_id',
        'pipeline_id',
        'pipeline_stage_id',
        'product_id',
        'assigned_user_id',
        'name',
        'description',
        'temperature',
        'priority',
        'size',
        'location',
        'estimated_value',
        'position',
        'source',
        'score',
        'expected_close_date',
        'won_at',
        'lost_at',
        'lost_reason',
        'closed_at',
        'extra',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => LeadTemperature::class,
            'priority' => LeadPriority::class,
            'size' => 'decimal:2',
            'estimated_value' => 'decimal:2',
            'position' => 'integer',
            'score' => 'integer',
            'expected_close_date' => 'date',
            'won_at' => 'datetime',
            'lost_at' => 'datetime',
            'closed_at' => 'datetime',
            'extra' => 'array',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function clientBusiness(): BelongsTo
    {
        return $this->belongsTo(ClientBusiness::class);
    }

    public function clientContact(): BelongsTo
    {
        return $this->belongsTo(ClientContact::class);
    }

    public function clientContacts(): BelongsToMany
    {
        return $this->belongsToMany(ClientContact::class, 'client_contact_lead');
    }

    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(Pipeline::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(PipelineStage::class, 'pipeline_stage_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(LeadEvent::class);
    }

    public function chatRooms(): HasMany
    {
        return $this->hasMany(ChatRoom::class);
    }
}
