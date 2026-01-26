<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
        'email',
        'region',
        'address',
        'bank_name',
        'bank_number',
        'is_active'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
