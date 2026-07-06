<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AiUsageQuota extends Model {
    protected $fillable = ['agency_id','period','credits_used','credits_limit'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
}
