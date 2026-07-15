<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_impact extends Model
{
    use HasFactory;

    protected $table = 'tbl_impact';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'title',
        'description',
        'img',
        'status',
    ];
}
