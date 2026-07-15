<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_review_images extends Model
{
    use HasFactory;

    protected $table = 'tbl_review_images';
    protected $primaryKey = 'image_id';
    public $timestamps = true;

    protected $fillable = [
        'review_id',
        'image_path',
        'display_order',
    ];

    // Relationship with review
    public function review()
    {
        return $this->belongsTo(tbl_product_review::class, 'review_id', 'review_id');
    }
}
