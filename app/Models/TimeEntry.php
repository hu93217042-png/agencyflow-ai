<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TimeEntry extends Model {
    use HasFactory;
    protected $fillable = [
        'agency_id','user_id','project_id','task_id','description',
        'started_at','ended_at','duration_seconds','hourly_rate',
        'cost','is_billable','is_invoiced','source',
    ];
    protected $casts = [
        'started_at'=>'datetime','ended_at'=>'datetime',
        'hourly_rate'=>'decimal:2','cost'=>'decimal:2',
        'is_billable'=>'boolean','is_invoiced'=>'boolean',
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
    public function getDurationFormattedAttribute(): string {
        $s = $this->duration_seconds;
        return sprintf('%02d:%02d:%02d', intdiv($s,3600), intdiv($s%3600,60), $s%60);
    }
}
