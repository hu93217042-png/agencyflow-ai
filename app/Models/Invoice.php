<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Invoice extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'agency_id','client_id','project_id','quote_id','invoice_number','issue_date','due_date',
        'status','subtotal','tax_percent','tax_amount','discount_percent','discount_amount',
        'total','amount_paid','currency','notes','terms','created_by','sent_at','paid_at','pdf_path',
    ];
    protected $casts = [
        'issue_date'=>'date','due_date'=>'date','sent_at'=>'datetime','paid_at'=>'datetime',
        'subtotal'=>'decimal:2','tax_percent'=>'decimal:2','tax_amount'=>'decimal:2',
        'discount_percent'=>'decimal:2','discount_amount'=>'decimal:2',
        'total'=>'decimal:2','amount_paid'=>'decimal:2',
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function quote(): BelongsTo { return $this->belongsTo(Quote::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function items(): HasMany { return $this->hasMany(InvoiceItem::class)->orderBy('sort_order'); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function getBalanceDueAttribute(): float { return $this->total - $this->amount_paid; }
    public function getIsOverdueAttribute(): bool {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'paid';
    }
}
