<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
class AiLog extends Model {
    use HasFactory;
    protected $fillable = [
        'agency_id','user_id','feature','model','prompt','response',
        'prompt_tokens','completion_tokens','total_tokens','cost',
        'status','error','subject_type','subject_id',
    ];
    protected $casts = ['cost'=>'decimal:4'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subject(): MorphTo { return $this->morphTo(); }
}
