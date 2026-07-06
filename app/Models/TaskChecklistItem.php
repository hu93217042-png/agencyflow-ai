<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TaskChecklistItem extends Model {
    use HasFactory;
    protected $fillable = ['task_id','title','is_completed','sort_order'];
    protected $casts = ['is_completed'=>'boolean'];
    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
}
