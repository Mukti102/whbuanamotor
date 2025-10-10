<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockInItem extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function stockIn()
    {
        return $this->belongsTo(StockIn::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
