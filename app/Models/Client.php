<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    public const STAGES = ['lead', 'prospect', 'negotiation', 'active', 'completed', 'lost'];

    protected $fillable = [
        'agency_id', 'user_id', 'client_category_id', 'company_name',
        'contact_name', 'email', 'phone', 'website', 'address', 'country',
        'tax_number', 'logo', 'stage', 'estimated_value', 'notes',
        'custom_fields', 'assigned_to', 'last_contacted_at', 'city',
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'custom_fields' => 'array',
        'last_contacted_at' => 'datetime',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ClientCategory::class, 'client_category_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(ClientContact::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ClientActivity::class)->latest();
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }
}
