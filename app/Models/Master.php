<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    use HasFactory;
    protected $table = 'masters';
    protected $primaryKey = 'id';
    public function containers()
    {
        return $this->hasMany(Container::class, 'master');
    }
    public function houses()
    {
        return $this->hasMany(House::class, 'master');
    }
}
