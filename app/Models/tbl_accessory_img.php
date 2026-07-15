<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_accessory_img extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_accessory_img';
    protected $primaryKey = 'img_id';
    public $timestamps = true;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'accessory_id',
        'image_nm',
        'sort_order',
        'status',
    ];
}
