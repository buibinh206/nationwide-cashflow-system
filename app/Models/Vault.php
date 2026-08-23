<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vault extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'code',
        'name',
        'min_cash_limit',
        'max_cash_limit',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_cash_limit' => 'decimal:2',
        'max_cash_limit' => 'decimal:2',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
