<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use CrudTrait;
    use HasFactory;
    // use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'vehicles';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    // protected $fillable = [];
    // protected $hidden = [];
    // protected $dates = ['deleted_at'];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
   

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function vehicletype()
    {
        return $this->belongsTo('\App\Models\VehicleType','vehicle_type_id');
    }

    public function user()
    {
        return $this->belongsTo('\App\Models\User','user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */
     public function setPictureAttribute($value)
    {
        \Log::info($value);
        \Log::info($_FILES);
        $attribute_name = "picture";
        $disk = "public";
        $path = $_FILES['picture']['name'];
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $destinationPath = public_path('storage') .'/vehicle';
        if (!file_exists(public_path('storage') .'/vehicle')) {
            mkdir(public_path('storage') .'/vehicle', 0777, true);
        }
        $filename = time().'.'.$ext;
        $tmp_name = $_FILES["picture"]["tmp_name"];
        move_uploaded_file($tmp_name, $destinationPath."/".$filename);
        $this->attributes['picture'] = $filename;
        \Log::info($this->attributes);
    }
}
