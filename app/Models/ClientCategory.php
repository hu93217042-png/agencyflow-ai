<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientCategory extends Model
{
    use HasFactory;

    protected $fillable = ['agency_id', 'name', 'color'];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}
