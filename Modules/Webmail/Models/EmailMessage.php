<?php

namespace Modules\Webmail\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_account_id',
        'message_id',
        'uid',
        'folder',
        'from_name',
        'from_email',
        'to',
        'cc',
        'bcc',
        'subject',
        'body_html',
        'body_plain',
        'has_attachments',
        'is_read',
        'is_starred',
        'date',
    ];

    protected $casts = [
        'to' => 'array',
        'cc' => 'array',
        'bcc' => 'array',
        'has_attachments' => 'boolean',
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
        'date' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(EmailAccount::class, 'email_account_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(EmailAttachment::class);
    }
}
