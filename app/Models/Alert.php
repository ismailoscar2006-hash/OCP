<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_RESOLVED = 'resolved';

    protected $fillable = [
        'zone_id',
        'level',
        'message',
        'status',
        // Legacy-compatible fields for existing MySQL schemas
        'scenario',
        'risk',
        'severity',
        'title',
        'is_resolved',
        'alerted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'alerted_at' => 'datetime',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}
