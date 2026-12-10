<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalServiceImage extends Model
{
    protected $primaryKey = 'service_key';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = ['photo' => 'array'];
}
