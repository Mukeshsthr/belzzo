<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class tbl_role_permission extends Model
{
    use HasFactory;

    protected $table = 'tbl_role_permission'; // Custom table name

    protected $primaryKey = 'id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'role_nm',
        'permission_nm',
        'user_id',
    ];

}
