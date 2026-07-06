<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Meeting extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'agency_id','project_id','client_id','organizer_id','title','description',
        'provider','meeting_url','external_meeting_id','external_meta',
        'starts_at','ends_at','timezone','status','notes','ai_summary','reminder_sent',
    ];
    protected $casts = [
        'starts_at'=>'datetime','ends_at'=>'datetime',
        'external_meta'=>'array','reminder_sent'=>'boolean',
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function organizer(): BelongsTo { return $this->belongsTo(User::class,'organizer_id'); }
    public function attendees(): HasMany { return $this->hasMany(MeetingAttendee::class); }
}
