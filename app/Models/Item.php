<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use SoftDeletes;
    protected $fillable = ['category_id', 'name', 'description', 'unit', 'quantity', 'low_stock_threshold', 'created_by', 'updated_by'];
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
    public function updater(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withTrashed(); }
    protected function casts(): array { return ['quantity' => 'integer', 'low_stock_threshold' => 'integer']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function donations(): HasMany { return $this->hasMany(Donation::class); }
    public function isLowStock(): bool { return $this->quantity <= $this->low_stock_threshold; }
    public function scopeLowStock(Builder $query): Builder { return $query->whereColumn('quantity', '<=', 'low_stock_threshold'); }
    public function stockStatus(): string { return $this->quantity === 0 ? 'out' : ($this->isLowStock() ? 'low' : 'ok'); }
}
