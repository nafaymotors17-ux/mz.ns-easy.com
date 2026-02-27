<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    protected $table = 'items';
    protected $primaryKey = 'id';
    protected $fillable = [
        'item', 'base', 'qty', 'cry', 'roe', 'price', 'taxrate', 'tax', 'inv', 
        'master', 'house', 'consignee', 'subtotal', 'created_by'
    ];
}
