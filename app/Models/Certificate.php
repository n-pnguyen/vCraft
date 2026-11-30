<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Chứng nhận của hộ (docs/03 mục 7.1)
class Certificate extends Model
{
    protected $fillable = [
        'workshop_id',
        'title',
        'issuer',
        'issued_on',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }
}
