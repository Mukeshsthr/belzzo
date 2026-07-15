<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_page_seo extends Model
{
    use HasFactory;

    protected $table = 'tbl_page_seo'; // Custom table name

    protected $primaryKey = 'seo_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'page_nm',
        'meta_title',
        'meta_keyword',
        'meta_description',
    ];

}
