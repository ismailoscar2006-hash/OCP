<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Threshold extends Model
{
    use HasFactory;

    protected $fillable = ['pollutant_id', 'max_value'];

    public function pollutant(): BelongsTo
    {
        return $this->belongsTo(Pollutant::class);
    }
}
