<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleType extends Model
{
    use CrudTrait;
    use HasFactory;
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'vehicle_types';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    // protected $fillable = [];
    // protected $hidden = [];
    protected $dates =['deleted_at'];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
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
        $destinationPath = public_path('storage') .'/vehicletype';
        if (!file_exists(public_path('storage') .'/vehicletype')) {
            mkdir(public_path('storage') .'/vehicletype', 0777, true);
        }
        $filename = time().'.'.$ext;
        $tmp_name = $_FILES["picture"]["tmp_name"];
        move_uploaded_file($tmp_name, $destinationPath."/".$filename);
        $this->attributes['picture'] = $filename;
        \Log::info($this->attributes);
    }
    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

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
}
