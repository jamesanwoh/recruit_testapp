<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job';
    protected $primaryKey = 'uuid';
    public $timestamps = false;
    protected $fillable = [
    'uuid',
    'job_title',
    'recruiter_id',
    'job_description',
    'start_date',
    'end_date',
    'created_at',
    'updated_at',
    ];
}
