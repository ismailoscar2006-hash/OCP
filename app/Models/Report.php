<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'report_date', 'file_path', 'excel_path'];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }
}
