<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public function guides(): BelongsToMany
    {
        return $this->belongsToMany(Guide::class)->withPivot('usage_note');
    }
}
