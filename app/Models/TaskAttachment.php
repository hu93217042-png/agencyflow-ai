<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TaskAttachment extends Model {
    use HasFactory;
    protected $fillable = ['task_id','uploaded_by','original_name','path','disk','mime_type','size'];
    protected $casts = ['size'=>'integer'];
    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class,'uploaded_by'); }
}
