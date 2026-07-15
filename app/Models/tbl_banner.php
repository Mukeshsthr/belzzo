<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_banner extends Model
{
    use HasFactory;

    protected $table = 'tbl_banner'; // Custom table name

    protected $primaryKey = 'banner_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'img_nm',
    ];

}
