<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = [
        'app_name',
        'app_description',
        'app_logo',
        'platform_name',
        'platform_link',
        'contact_phone',
        'contact_email',
        'contact_address',
        'latitude',
        'longitude',
    ];
}
