<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_product'; // Custom table name

    protected $primaryKey = 'product_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'product_nm',
        'product_cd',
        'hsn_code',
        'product_thumbnail_img',
        'slug',
        'category_id',
        'sub_category_id',
        'low_stock_qty',
        'product_live_area',
        'discount',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'total_qty',
        'remaining_qty',
        'product_tag',
        'product_description',
        'sell_qty',
        'status',
        'reserve_qty',
        'return_policy',
    ];

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(tbl_category::class, 'category_id', 'category_id');
    }

    // Relationship with subcategory
    public function subCategory()
    {
        return $this->belongsTo(tbl_sub_category::class, 'sub_category_id', 'sub_category_id');
    }

}
