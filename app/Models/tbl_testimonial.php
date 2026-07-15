<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_testimonial extends Model
{
    use HasFactory;

    protected $table = 'tbl_testimonial'; // Custom table name

    protected $primaryKey = 'id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'name',
        'designation',
        'description',
        'rating',
        'user_img',
        'status',
    ];

}
