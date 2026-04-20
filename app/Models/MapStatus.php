<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MapStatus extends Model
{
    use HasFactory;

    protected $fillable = ['zone_id', 'scenario', 'status_color', 'label', 'updated_for_at'];

    protected function casts(): array
    {
        return [
            'updated_for_at' => 'datetime',
        ];
    }

    public function getColorAttribute(): ?string
    {
        return $this->status_color;
    }

    public function setColorAttribute(string $value): void
    {
        $this->attributes['status_color'] = $value;
    }

    public function getStatusAttribute(): ?string
    {
        return $this->scenario;
    }

    public function setStatusAttribute(string $value): void
    {
        $this->attributes['scenario'] = strtoupper($value);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}
