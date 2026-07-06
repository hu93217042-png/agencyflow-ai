<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Quote extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'agency_id','client_id','project_id','quote_number','issue_date','expiry_date',
        'status','subtotal','tax_percent','tax_amount','discount_percent','discount_amount',
        'total','currency','notes','terms','created_by','sent_at','responded_at',
    ];
    protected $casts = [
        'issue_date'=>'date','expiry_date'=>'date','sent_at'=>'datetime','responded_at'=>'datetime',
        'subtotal'=>'decimal:2','tax_percent'=>'decimal:2','tax_amount'=>'decimal:2',
        'discount_percent'=>'decimal:2','discount_amount'=>'decimal:2','total'=>'decimal:2',
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function items(): HasMany { return $this->hasMany(QuoteItem::class)->orderBy('sort_order'); }
}
