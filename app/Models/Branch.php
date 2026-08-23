<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'image_url',
        'province',
        'address',
        'hotline',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function vaults()
    {
        return $this->hasMany(Vault::class);
    }
}
