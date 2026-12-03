<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuideStep extends Model
{
    use HasFactory;

    protected $fillable = ['position', 'title', 'body', 'safety_note'];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }
}
