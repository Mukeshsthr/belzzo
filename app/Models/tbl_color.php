<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_color extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_color'; // Custom table name

    protected $primaryKey = 'color_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'color_nm',
        'color_cd',
        'seq_no',
    ];

}
