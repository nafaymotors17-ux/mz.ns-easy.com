<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class House extends Model
{
    use HasFactory;
    protected $table = 'houses';
    protected $primaryKey = 'id';
    public function clientrd()
    {
        return $this->belongsTo(Client::class, 'consignee');
    }
    public function masterrd()
    {
        return $this->belongsTo(Master::class, 'master');
    }
    public function invs()
    {
        return $this->hasMany(Inv::class, 'house');
    } 
    public function containers()
    {
        return $this->hasMany(Container::class, 'house');
    }
    public function client()
    {
        return $this->belongsTo(Client::class, 'consignee');
    }
    public function releasedrd(){
        return $this->belongsTo(User::class,'released_by');
    }

    public function daysUntilEta()
    {
        $eta = $this->eta;

        if (!$eta) {
            return null; // Handle the case where 'eta' is not set
        }

        $etaDate = Carbon::parse($eta);
        $today = Carbon::now();

        // Calculate the difference in days
        return $today->diffInDays($etaDate);
    }
}
