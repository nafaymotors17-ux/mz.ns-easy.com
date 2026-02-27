<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inv extends Model
{
    use HasFactory;
    protected $table = 'invs';
    protected $primaryKey = 'id';
    public function clientrd(){
        return $this->belongsTo(Client::class,'consignee');
    }
    public function masterrd(){
        return $this->belongsTo(Master::class,'master');
    }
    public function houserd(){
        return $this->belongsTo(House::class,'house');
    } 
    public function createrd(){
        return $this->belongsTo(User::class,'created_by');
    }
    public function approvedrd(){
        return $this->belongsTo(User::class,'approved_by');
    }
}
