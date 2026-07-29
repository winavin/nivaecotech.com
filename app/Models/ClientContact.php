<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_business_id',
        'name',
        'email',
        'phone',
        'job_title',
        'notes',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(ClientBusiness::class, 'client_business_id');
    }
}
