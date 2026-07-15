<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_accessory_accordion extends Model
{
    use HasFactory;

    protected $table = 'tbl_accessory_accordion';
    protected $primaryKey = 'accordion_id';
    public $timestamps = true;

    protected $fillable = [
        'accessory_id',
        'title',
        'description',
        'sort_order',
    ];
}
