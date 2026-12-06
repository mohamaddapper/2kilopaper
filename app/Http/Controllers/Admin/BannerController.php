<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $position = $request->query('position');
        $query = Banner::with('company')->orderBy('position')->orderBy('sort_order')->latest('id');
        if ($position && array_key_exists($position, Banner::POSITIONS)) {
            $query->where('position', $position);
        }
        $banners = $query->get();
        $companies = Company::orderBy('name')->get();

        return view('admin.banners', compact('banners', 'companies', 'position'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'position' => 'required|in:' . implode(',', array_keys(Banner::POSITIONS)),
            'company_id' => 'nullable|exists:companies,id',
            'target_url' => 'nullable|url|max:2000',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'mobile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        $file = $request->file('image');
        $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $dest = public_path('uploads/banners');
        if (!file_exists($dest)) {
            mkdir($dest, 0755, true);
        }
        $file->move($dest, $fileName);

        $mobileImagePath = null;
        if ($request->hasFile('mobile_image')) {
            $mFile = $request->file('mobile_image');
            $mName = time() . '_m_' . Str::random(8) . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($dest, $mName);
            $mobileImagePath = 'uploads/banners/' . $mName;
        }

        Banner::create([
            'title' => $validated['title'],
            'position' => $validated['position'],
            'company_id' => $validated['company_id'] ?? null,
            'target_url' => $validated['target_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'image' => 'uploads/banners/' . $fileName,
            'mobile_image' => $mobileImagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'بنر تبلیغاتی با موفقیت ثبت شد.');
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'position' => 'required|in:' . implode(',', array_keys(Banner::POSITIONS)),
            'company_id' => 'nullable|exists:companies,id',
            'target_url' => 'nullable|url|max:2000',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'mobile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $validated['title'],
            'position' => $validated['position'],
            'company_id' => $validated['company_id'] ?? null,
            'target_url' => $validated['target_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && file_exists(public_path($banner->image))) {
                @unlink(public_path($banner->image));
            }
            $file = $request->file('image');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/banners');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $fileName);
            $data['image'] = 'uploads/banners/' . $fileName;
        }

        if ($request->hasFile('mobile_image')) {
            if ($banner->mobile_image && file_exists(public_path($banner->mobile_image))) {
                @unlink(public_path($banner->mobile_image));
            }
            $mFile = $request->file('mobile_image');
            $mName = time() . '_m_' . Str::random(8) . '.' . $mFile->getClientOriginalExtension();
            $dest = public_path('uploads/banners');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $mFile->move($dest, $mName);
            $data['mobile_image'] = 'uploads/banners/' . $mName;
        }

        $banner->update($data);

        return back()->with('success', 'بنر با موفقیت ویرایش شد.');
    }

    public function toggle(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        return back()->with('success', 'وضعیت بنر تغییر کرد.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image && file_exists(public_path($banner->image))) {
            @unlink(public_path($banner->image));
        }
        $banner->delete();
        return back()->with('success', 'بنر حذف شد.');
    }
}
