<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle_Availities extends Model
{
    use HasFactory;
    protected $table = 'vehicle_availities';

    public $fillable = ['vehicle_id','pickup_date','drop_date'];


    public function vehicle(){
        return $this->belongsTo(Vehicle::class);
    }
}
