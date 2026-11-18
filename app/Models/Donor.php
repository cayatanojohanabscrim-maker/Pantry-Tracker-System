<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $fillable = ['name', 'contact_number', 'email', 'address', 'type'];
    public function donations(): HasMany { return $this->hasMany(Donation::class); }
}
