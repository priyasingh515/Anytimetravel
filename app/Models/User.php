<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use CrudTrait;
    use HasApiTokens, HasFactory, Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'aadhar_number',
        'aadhar_image_front',
        'aadhar_image_back',
        'driving_license_number',
        'driving_license_image',
        'occ_image',
        'occupation_id',
        'occupation',
        'profile_image',
        'emergency_contact',
        'password',
        'deleted_at',
        'is_approved',
        'is_edited',
        'new_email',
        'new_phone',
        'new_address',
        'new_aadhar_number',
        'new_aadhar_image_front',
        'new_aadhar_image_back',
        'new_driving_license_number',
        'new_driving_license_image',
        'new_occ_image',
        'new_occupation_id',
        'new_occupation',
        'new_profile_image',
        'new_emergency_contact',
    ];

    protected $dates = ['deleted_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        // ❌ 'password' => 'hashed',  (Laravel 10 feature, remove for Laravel 9)
    ];

    /**
     * Automatically hash password when setting it
     */
    public function setPasswordAttribute($input)
    {
        if ($input) {
            $this->attributes['password'] = Hash::needsRehash($input)
                ? Hash::make($input)
                : $input;
        }
    }

    public function setAadharImageFrontAttribute($value)
    {
        $attribute_name = "aadhar_image_front";
        $disk = "public";
        $destination_path = "uploads/users/aadhar";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }

    public function setAadharImageBackAttribute($value)
    {
        $attribute_name = "aadhar_image_back";
        $disk = "public";
        $destination_path = "uploads/users/aadhar";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }

    public function setDrivingLicenseImageAttribute($value)   // ✅ ab match ho gaya
    {
        $attribute_name = "driving_license_image";
        $disk = "public";
        $destination_path = "uploads/users/driving";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }
    public function setProfileImageAttribute($value)
    {
        $attribute_name = "profile_image";
        $disk = "public";
        $destination_path = "uploads/users/profile";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }
    public function setOccupationAttribute($value)
    {
        $attribute_name = "occ_image";
        $disk = "public";
        $destination_path = "uploads/users/occupation";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }

     
}
