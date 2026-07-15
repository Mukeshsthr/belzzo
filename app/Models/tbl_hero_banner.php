<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_hero_banner extends Model
{
    use HasFactory;

    protected $table = 'tbl_hero_banner';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'title',
        'subtitle',
        'animated_title',
        'animated_subtitle',
        'title_highlight',
        'description',
        'point1_title',
        'point1_desc',
        'point2_title',
        'point2_desc',
        'point3_title',
        'point3_desc',
        'point4_title',
        'point4_desc',
        'button_text',
        'button_link',
        'image',
    ];
}
