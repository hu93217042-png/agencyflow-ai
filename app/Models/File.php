<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
class File extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'agency_id','folder_id','project_id','client_id','original_name','path',
        'disk','mime_type','size','category','is_client_visible','uploaded_by',
    ];
    protected $casts = ['size'=>'integer','is_client_visible'=>'boolean'];
    protected $appends = ['url','size_formatted'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function folder(): BelongsTo { return $this->belongsTo(Folder::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class,'uploaded_by'); }
    public function getUrlAttribute(): string { return Storage::disk($this->disk)->url($this->path); }
    public function getSizeFormattedAttribute(): string {
        $b = $this->size;
        if ($b < 1024) return $b.' B';
        if ($b < 1048576) return round($b/1024,1).' KB';
        return round($b/1048576,1).' MB';
    }
}
