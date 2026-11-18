<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = ['donor_id', 'item_id', 'quantity', 'date_received', 'notes', 'created_by'];
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
    protected function casts(): array { return ['date_received' => 'date', 'quantity' => 'integer']; }
    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class)->withTrashed(); }
}
