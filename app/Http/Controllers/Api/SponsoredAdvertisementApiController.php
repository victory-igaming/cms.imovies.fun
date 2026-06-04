<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SponsoredAdvertisement;

class SponsoredAdvertisementApiController extends Controller
{
    public function index()
    {
        $sponsors = SponsoredAdvertisement::where('status', true)
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->get()
            ->map(function ($sponsor) {
                return [
                    'id' => $sponsor->id,
                    'title' => $sponsor->title,
                    'subtitle' => $sponsor->subtitle,
                    'description' => $sponsor->description,
                    'image_url' => $sponsor->image_url,
                    'target_url' => $sponsor->target_url,
                    'badge_text' => $sponsor->badge_text,
                    'cta_text' => $sponsor->cta_text,
                    'gradient_from' => $sponsor->gradient_from,
                    'gradient_to' => $sponsor->gradient_to,
                    'display_order' => $sponsor->display_order,
                ];
            });

        return response()->json($sponsors);
    }
}