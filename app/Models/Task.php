<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Task extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'agency_id','project_id','task_column_id','parent_task_id','title','description',
        'status','priority','assigned_to','created_by','start_date','due_date',
        'completed_at','estimated_hours','sort_order','is_client_visible','tags',
    ];
    protected $casts = [
        'start_date'=>'date','due_date'=>'date','completed_at'=>'datetime',
        'estimated_hours'=>'decimal:2','is_client_visible'=>'boolean','tags'=>'array',
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function column(): BelongsTo { return $this->belongsTo(TaskColumn::class,'task_column_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(Task::class,'parent_task_id'); }
    public function subtasks(): HasMany { return $this->hasMany(Task::class,'parent_task_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class,'assigned_to'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function comments(): HasMany { return $this->hasMany(TaskComment::class)->latest(); }
    public function attachments(): HasMany { return $this->hasMany(TaskAttachment::class); }
    public function checklistItems(): HasMany { return $this->hasMany(TaskChecklistItem::class)->orderBy('sort_order'); }
    public function timeEntries(): HasMany { return $this->hasMany(TimeEntry::class); }
}
