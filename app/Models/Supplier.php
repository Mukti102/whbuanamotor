<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'category',
    ];

    public function stockIns(){
        return $this->hasMany(StockIn::class);
    }
}
