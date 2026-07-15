<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_product_review extends Model
{
    use HasFactory;

    protected $table = 'tbl_product_review'; // Custom table name

    protected $primaryKey = 'review_id'; // Custom primary key
    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'product_id',
        'order_id',
        'user_id',
        'name',
        'email',
        'description',
        'star',
        'status',
    ];

    // Relationship with review images
    public function images()
    {
        return $this->hasMany(tbl_review_images::class, 'review_id', 'review_id')->orderBy('display_order');
    }

    // Relationship with product
    public function product()
    {
        return $this->belongsTo(tbl_product::class, 'product_id', 'product_id');
    }

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(tbl_user::class, 'user_id', 'user_id');
    }

    // Relationship with order
    public function order()
    {
        return $this->belongsTo(tbl_order::class, 'order_id', 'order_id');
    }
}

