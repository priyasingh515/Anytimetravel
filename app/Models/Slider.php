<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slider extends Model
{
    use CrudTrait;
    use HasFactory;
    use SoftDeletes;

    protected $table = 'sliders';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    protected $fillable = ['caption', 'title', 'description', 'logo', 'status'];

    // Upload mutator for logo
    public function setLogoAttribute($value)
    {
        $attribute_name = "logo";
        $disk = "public";
        $destination_path = "slider";

        // Upload a file to disk and set path
        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }

   

}
