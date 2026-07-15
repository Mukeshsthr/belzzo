<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tbl_about_us extends Model
{
    protected $table = 'tbl_about_us';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'description',
        'user_name',
        'designation',
        'user_img',
        'about_img',
    ];
}
