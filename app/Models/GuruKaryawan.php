<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruKaryawan extends Model
{
    protected $table = 'guru_karyawan';
    protected $primaryKey = 'NBM';
    public $incrementing = false;
    public $timestamps = false;
}
