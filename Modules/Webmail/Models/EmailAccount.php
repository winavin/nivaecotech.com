<?php

namespace Modules\Webmail\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'smtp_host',
        'smtp_port',
        'smtp_encryption',
        'smtp_username',
        'smtp_password',
        'protocol',
        'incoming_host',
        'incoming_port',
        'incoming_encryption',
        'incoming_username',
        'incoming_password',
        'is_active',
        'is_default',
        'last_synced_at',
    ];

    protected $casts = [
        'smtp_password' => 'encrypted',
        'incoming_password' => 'encrypted',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'last_synced_at' => 'datetime',
        'smtp_port' => 'integer',
        'incoming_port' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(EmailMessage::class);
    }
}
