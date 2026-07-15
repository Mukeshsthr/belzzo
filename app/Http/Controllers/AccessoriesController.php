<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\tbl_page_seo;
use App\Models\tbl_accessory;
use App\Models\tbl_sub_category;
use App\Models\tbl_accessory_accordion;
use App\Models\tbl_accessory_img;

class AccessoriesController extends Controller
{
    public function index(Request $request)
    {
        // Verify unknown user session
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        // Fetch accessories from tbl_accessory
        $accessories = tbl_accessory::leftJoin('tbl_sub_category', 'tbl_accessory.sub_category_id', '=', 'tbl_sub_category.sub_category_id')
            ->select('tbl_accessory.*', 'tbl_sub_category.sub_category_nm')
            ->where('tbl_accessory.status', 1)
            ->whereRaw('(tbl_accessory.total_qty - tbl_accessory.sell_qty - tbl_accessory.reserve_qty) > 0')
            ->orderBy('tbl_accessory.created_at', 'desc')
            ->get();

        // Fetch sub categories for filter pills
        $subCategories = tbl_sub_category::orderBy('seq_no')->get();

        // Get SEO data
        $PageSeo = tbl_page_seo::where('page_nm', 'Accessories-Page')->first();

        if (!$PageSeo) {
            $PageSeo = (object) [
                'meta_title' => 'Accessories - Belzzo',
                'meta_description' => 'Premium accessories for kids footwear',
                'meta_keyword' => 'accessories, kids shoes, belzzo'
            ];
        }

        return view('accessories.index', compact('accessories', 'subCategories', 'PageSeo'));
    }

    public function show(Request $request, $slug)
    {
        // Ensure session is initialized so cart/wishlist AJAX works
        if ($request->session()->get('website_unknown_user') == null) {
            $this->VerifyUnknownUser($request);
        }

        $accessory = tbl_accessory::leftJoin('tbl_sub_category', 'tbl_accessory.sub_category_id', '=', 'tbl_sub_category.sub_category_id')
            ->select('tbl_accessory.*', 'tbl_sub_category.sub_category_nm')
            ->where('tbl_accessory.slug', $slug)
            ->where('tbl_accessory.status', 1)
            ->firstOrFail();

        $availableQty = $accessory->total_qty - $accessory->sell_qty - $accessory->reserve_qty;

        // Accordion items
        $accessoryAccordionItems = tbl_accessory_accordion::where('accessory_id', $accessory->accessory_id)
            ->orderBy('sort_order')
            ->get(['title', 'description']);

        // Gallery images
        $accessoryGalleryImages = tbl_accessory_img::where('accessory_id', $accessory->accessory_id)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get(['img_id', 'image_nm']);

        // Related accessories (same sub_category, excluding current)
        $relatedAccessories = tbl_accessory::where('status', 1)
            ->where('sub_category_id', $accessory->sub_category_id)
            ->where('accessory_id', '!=', $accessory->accessory_id)
            ->whereRaw('(total_qty - sell_qty - reserve_qty) > 0')
            ->limit(4)
            ->get();

        // If not enough related from same sub_category, fill with other accessories
        if ($relatedAccessories->count() < 4) {
            $excludeIds = $relatedAccessories->pluck('accessory_id')->push($accessory->accessory_id)->toArray();
            $moreAccessories = tbl_accessory::where('status', 1)
                ->whereNotIn('accessory_id', $excludeIds)
                ->whereRaw('(total_qty - sell_qty - reserve_qty) > 0')
                ->limit(4 - $relatedAccessories->count())
                ->get();
            $relatedAccessories = $relatedAccessories->merge($moreAccessories);
        }

        $PageSeo = (object) [
            'meta_title' => $accessory->accessory_nm . ' - Belzzo',
            'meta_description' => $accessory->description ?? 'Premium accessories for kids footwear',
            'meta_keyword' => 'accessories, ' . $accessory->accessory_nm . ', belzzo'
        ];

        return view('accessories.show', compact('accessory', 'availableQty', 'relatedAccessories', 'accessoryAccordionItems', 'accessoryGalleryImages', 'PageSeo'));
    }

    private function VerifyUnknownUser(Request $request)
    {
        $tempId = 'TEMP_' . uniqid() . '_' . time();
        $request->session()->put('website_unknown_user', $tempId);
        return $tempId;
    }
}
