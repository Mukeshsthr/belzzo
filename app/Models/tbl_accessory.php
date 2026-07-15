<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_accessory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_accessory';
    protected $primaryKey = 'accessory_id';
    public $timestamps = true;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'accessory_nm',
        'slug',
        'description',
        'sub_category_id',
        'accessory_img',
        'price',
        'offer_price',
        'total_qty',
        'sell_qty',
        'reserve_qty',
        'status',
        'return_policy',
    ];

    public function subCategory()
    {
        return $this->belongsTo(tbl_sub_category::class, 'sub_category_id', 'sub_category_id');
    }
}
