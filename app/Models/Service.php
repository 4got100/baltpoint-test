<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = ['title', 'content', 'theme_id'];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
