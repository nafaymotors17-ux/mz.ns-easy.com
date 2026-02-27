<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Container extends Model
{
    use HasFactory;
    protected $table = 'containers';
    protected $primaryKey = 'id';
    public function houserd()
    {
        return $this->belongsTo(House::class, 'house');
    }
    public function master()
    {
        return $this->belongsTo(Master::class, 'master');
    }
}
