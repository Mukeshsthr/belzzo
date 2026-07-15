<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_setting extends Model
{
    use HasFactory;

    protected $table = 'tbl_setting'; // Custom table name

    protected $primaryKey = 'id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'website_title',
        'contact_1',
        'contact_2',
        'email_1',
        'email_2',
        'address',
        'facebook_link',
        'instagram_link',
        'youtube_link',
        'linkedin_link',
        'header_logo',
        'footer_logo',
        'invoice_company_name',
        'invoice_phone',
        'invoice_email',
        'invoice_domain',
        'invoice_customer_care',
        'return_policy_days',
        'seller_legal_name',
        'seller_gstin',
        'seller_state',
        'toll_free_number',
        'invoice_signature',
        'company_seal',
		'partial_cod_amount',
    ];

}
