<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class QuoteItem extends Model {
    use HasFactory;
    protected $fillable = ['quote_id','title','description','quantity','unit_price','total','sort_order'];
    protected $casts = ['quantity'=>'decimal:2','unit_price'=>'decimal:2','total'=>'decimal:2'];
    public function quote(): BelongsTo { return $this->belongsTo(Quote::class); }
}
