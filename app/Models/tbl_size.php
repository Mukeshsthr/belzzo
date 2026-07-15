<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_size extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_size'; // Custom table name

    protected $primaryKey = 'size_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'size',
        'seq_no',
    ];

}
