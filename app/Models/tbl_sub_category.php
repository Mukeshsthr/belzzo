<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_sub_category extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_sub_category'; // Custom table name

    protected $primaryKey = 'sub_category_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'category_id',
        'sub_category_nm',
        'seq_no',
    ];

}
