<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rcpt extends Model
{
    use HasFactory;
    protected $table = 'rcpts';
    protected $primaryKey = 'id';
    public function invrd(){
        return $this->belongsTo(Inv::class,'inv');
    }
    public function masterrd(){
        return $this->belongsTo(Master::class,'master');
    }
    public function houserd(){
        return $this->belongsTo(House::class,'house');
    }
    public function clientrd(){
        return $this->belongsTo(Client::class,'consignee');
    }
}
