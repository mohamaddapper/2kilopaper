<?php

namespace App\Http\Controllers;

use App\Models\Banner;

class BannerController extends Controller
{
    public function click(Banner $banner)
    {
        $banner->increment('clicks_count');

        if ($banner->target_url) {
            return redirect()->away($banner->target_url);
        }

        if ($banner->company) {
            return redirect()->route('companies.show', $banner->company);
        }

        return redirect('/');
    }
}
