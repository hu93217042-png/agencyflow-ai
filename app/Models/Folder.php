<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Folder extends Model {
    use HasFactory;
    protected $fillable = ['agency_id','parent_id','project_id','name','created_by'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function parent(): BelongsTo { return $this->belongsTo(Folder::class,'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Folder::class,'parent_id'); }
    public function files(): HasMany { return $this->hasMany(File::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
}
