<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Popup extends Model
{
    use CrudTrait;
    use HasFactory;
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'popups';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    // protected $fillable = [];
    // protected $hidden = [];
    protected $dates = ['deleted_at'];
    
    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
    //  public function setImageAttribute($value)
    // {
    //     \Log::info($value);
    //     \Log::info($_FILES);
    //     $attribute_name = "image";
    //     $disk = "public";
    //     $path = $_FILES['image']['name'];
    //     $ext = pathinfo($path, PATHINFO_EXTENSION);
    //     $destinationPath = public_path('storage') .'/popup';
    //     if (!file_exists(public_path('storage') .'/popup')) {
    //         mkdir(public_path('storage') .'/popup', 0777, true);
    //     }
    //     $filename = time().'.'.$ext;
    //     $tmp_name = $_FILES["image"]["tmp_name"];
    //     move_uploaded_file($tmp_name, $destinationPath."/".$filename);
    //     $this->attributes['image'] = $filename;
    //     \Log::info($this->attributes);
    // }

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
