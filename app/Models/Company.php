<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //protected $table = 'job';
    //protected $primaryKey = 'uuid';
    //public $timestamps = false;
    protected $fillable = [
    'uuid',
    'company_name',
    'email',
    'phone',
    'address',
    'password',
    'created_at',
    'updated_at',
    ];
}
