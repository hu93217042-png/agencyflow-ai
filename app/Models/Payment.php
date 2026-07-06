<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Payment extends Model {
    use HasFactory;
    protected $fillable = ['invoice_id','amount','currency','method','reference','paid_at','notes','recorded_by'];
    protected $casts = ['amount'=>'decimal:2','paid_at'=>'date'];
    public function invoice(): BelongsTo { return $this->belongsTo(Invoice::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class,'recorded_by'); }
}
