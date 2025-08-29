<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Generalsetting extends Model
{
    use CrudTrait;
    use HasFactory;
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'general_settings';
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
    public function setLogoAttribute($value)
    {
        \Log::info($value);
        \Log::info($_FILES);
        $attribute_name = "logo";
        $disk = "public";
        $path = $_FILES['logo']['name'];
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $destinationPath = public_path('logo');
        if (!file_exists(public_path('logo'))) {
            mkdir(public_path('logo') , 0777, true);
        }
        $filename = time().'.'.$ext;
        $tmp_name = $_FILES["logo"]["tmp_name"];
        move_uploaded_file($tmp_name, $destinationPath."/".$filename);
        $this->attributes['logo'] = $filename;
        \Log::info($this->attributes);
    }

    public function setFaviconAttribute($value)
    {
        \Log::info($value);
        \Log::info($_FILES);
        $attribute_name = "favicon";
        $disk = "public";
        $path = $_FILES['favicon']['name'];
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $destinationPath = public_path('storage') .'/favicon';
        if (!file_exists(public_path('storage') .'/favicon')) {
            mkdir(public_path('storage') .'/favicon', 0777, true);
        }
        $filename = time().'.'.$ext;
        $tmp_name = $_FILES["favicon"]["tmp_name"];
        move_uploaded_file($tmp_name, $destinationPath."/".$filename);
        $this->attributes['favicon'] = $filename;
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
