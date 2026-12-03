<?php

namespace App\Http\Controllers;

use App\Models\Banner;

class BannerController extends Controller
{
    public function click(Banner $banner)
    {
        $banner->increment('clicks_count');

        $clicked = session()->get('clicked_banner_ids', []);
        if (!in_array($banner->id, $clicked, true)) {
            $banner->increment('unique_clicks_count');
            $clicked[] = $banner->id;
            session()->put('clicked_banner_ids', $clicked);
        }

        if ($banner->target_url) {
            return redirect()->away($banner->target_url);
        }

        if ($banner->company) {
            return redirect()->route('company', $banner->company);
        }

        return redirect('/');
    }
}
