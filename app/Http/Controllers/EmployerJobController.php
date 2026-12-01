<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Province;
use Illuminate\Http\Request;

class EmployerJobController extends Controller
{
    private function userCanPostJobs(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        return $user->companies()->get()->contains(fn (Company $c) => $c->hasActiveBenefits());
    }

    public function create(Request $request)
    {
        if (!$this->userCanPostJobs()) {
            return redirect()->route('dashboard')
                ->with('error', 'درج آگهی استخدام مخصوص شرکت‌های دارای اشتراک فعال است. ابتدا اشتراک تهیه کنید.');
        }

        $companies = auth()->user()->isAdmin()
            ? Company::orderBy('name')->get(['id', 'name', 'province_id', 'city_id', 'address', 'phone', 'email'])
            : auth()->user()->companies()->get();
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $provinces = Province::with('cities')->orderBy('name')->get();
        $locationsTree = Province::with('cities')->orderBy('name')->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'cities' => $p->cities->map(fn($c) => ['id' => $c->id, 'name' => $c->name]),
            ];
        });

        $job = new JobPosting();
        $copiedFromTitle = null;

        if ($request->filled('copy_from')) {
            $source = JobPosting::find($request->input('copy_from'));
            if ($source && ($source->user_id === auth()->id() || auth()->user()->isAdmin())) {
                $copiedFromTitle = $source->title;
                $job = $source->replicate();
                $job->title = '';
            }
        }

        $companyDefaults = [];
        foreach ($companies as $c) {
            $latestJob = JobPosting::where('company_id', $c->id)->latest('id')->first();
            $companyDefaults[$c->id] = [
                'province_id' => $latestJob?->province_id ?? $c->province_id,
                'city_id' => $latestJob?->city_id ?? $c->city_id,
                'address' => $latestJob?->address ?? $c->address,
                'contact_phone' => $latestJob?->contact_phone ?? $c->phone,
                'contact_email' => $latestJob?->contact_email ?? $c->email,
                'workplace_type' => $latestJob?->workplace_type,
                'contact_type' => $latestJob?->contact_type,
            ];
        }

        return view('dashboard.jobs.form', compact('companies', 'categories', 'provinces', 'locationsTree', 'job', 'copiedFromTitle', 'companyDefaults'));
    }

    public function store(Request $request)
    {
        if (!$this->userCanPostJobs()) {
            return redirect()->route('dashboard')
                ->with('error', 'درج آگهی استخدام مخصوص شرکت‌های دارای اشتراک فعال است.');
        }

        $validated = $this->validateJob($request);
        $validated['user_id'] = auth()->id();
        $validated['slug'] = JobPosting::makeSlug($validated['title']);
        $validated['status'] = auth()->user()->isAdmin() ? 'active' : 'pending';
        $validated['expires_at'] = now()->addDays(30);

        // Process Benefits checkbox array
        $validated['benefits'] = [
            'has_service' => $request->boolean('benefits.has_service'),
            'service_routes' => $request->input('benefits.service_routes'),
            'has_meal' => $request->boolean('benefits.has_meal'),
            'meal_types' => $request->input('benefits.meal_types', []),
            'has_accommodation' => $request->boolean('benefits.has_accommodation'),
            'has_insurance' => $request->boolean('benefits.has_insurance'),
            'has_supplementary_insurance' => $request->boolean('benefits.has_supplementary_insurance'),
            'has_bonus' => $request->boolean('benefits.has_bonus'),
            'messenger_whatsapp' => $request->boolean('benefits.messenger_whatsapp'),
            'messenger_telegram' => $request->boolean('benefits.messenger_telegram'),
            'age_mode' => $request->input('benefits.age_mode', 'any'),
            'age_min' => $request->input('benefits.age_mode') === 'range' ? $request->input('benefits.age_min') : null,
            'age_max' => $request->input('benefits.age_mode') === 'range' ? $request->input('benefits.age_max') : null,
        ];

        // Process Skills array
        $skillsInput = $request->input('skills') ?? [];
        if (is_string($skillsInput)) {
            $skillsInput = array_filter(array_map('trim', preg_split('/[,،]+/u', $skillsInput)));
        }
        $validated['skills'] = array_values(array_filter(is_array($skillsInput) ? $skillsInput : []));

        $created = JobPosting::create($validated);

        if ($request->input('after_save') === 'create_another') {
            return redirect()->route('employer.jobs.create', ['copy_from' => $created->id])
                ->with('ok', 'آگهی «' . $created->title . '» منتشر شد! مشخصات قبلی آماده است؛ عنوان شغلی بعدی را وارد کنید.');
        }

        $msg = $validated['status'] === 'active'
            ? 'آگهی استخدام با موفقیت ثبت و منتشر گردید.'
            : 'آگهی استخدام ثبت شد و پس از بررسی و تایید منتشر خواهد شد.';

        return redirect()->to(route('dashboard') . '#jobs')->with('ok', $msg);
    }

    public function edit(JobPosting $job)
    {
        if ($job->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $companies = auth()->user()->isAdmin()
            ? Company::orderBy('name')->get(['id', 'name'])
            : auth()->user()->companies()->get();
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $provinces = Province::with('cities')->orderBy('name')->get();
        $locationsTree = Province::with('cities')->orderBy('name')->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'cities' => $p->cities->map(fn($c) => ['id' => $c->id, 'name' => $c->name]),
            ];
        });

        return view('dashboard.jobs.form', compact('companies', 'categories', 'provinces', 'locationsTree', 'job'));
    }

    public function update(Request $request, JobPosting $job)
    {
        if ($job->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $this->validateJob($request);

        $validated['benefits'] = [
            'has_service' => $request->boolean('benefits.has_service'),
            'service_routes' => $request->input('benefits.service_routes'),
            'has_meal' => $request->boolean('benefits.has_meal'),
            'meal_types' => $request->input('benefits.meal_types', []),
            'has_accommodation' => $request->boolean('benefits.has_accommodation'),
            'has_insurance' => $request->boolean('benefits.has_insurance'),
            'has_supplementary_insurance' => $request->boolean('benefits.has_supplementary_insurance'),
            'has_bonus' => $request->boolean('benefits.has_bonus'),
            'messenger_whatsapp' => $request->boolean('benefits.messenger_whatsapp'),
            'messenger_telegram' => $request->boolean('benefits.messenger_telegram'),
            'age_mode' => $request->input('benefits.age_mode', 'any'),
            'age_min' => $request->input('benefits.age_mode') === 'range' ? $request->input('benefits.age_min') : null,
            'age_max' => $request->input('benefits.age_mode') === 'range' ? $request->input('benefits.age_max') : null,
        ];

        $skillsInput = $request->input('skills') ?? [];
        if (is_string($skillsInput)) {
            $skillsInput = array_filter(array_map('trim', preg_split('/[,،]+/u', $skillsInput)));
        }
        $validated['skills'] = array_values(array_filter(is_array($skillsInput) ? $skillsInput : []));

        $job->fill($validated);
        if (!auth()->user()->isAdmin()) {
            $diff = \App\Support\ChangeSummary::build($job, [
                'title' => 'عنوان شغل',
                'job_type' => 'نوع همکاری',
                'salary_type' => 'نوع حقوق',
                'salary_min' => 'حداقل حقوق',
                'salary_max' => 'حداکثر حقوق',
                'address' => 'آدرس',
                'description' => 'شرح شغل',
                'requirements' => 'شرایط احراز',
                'contact_phone' => 'تلفن تماس',
                'contact_whatsapp' => 'شماره پیام‌رسان',
                'contact_email' => 'ایمیل',
            ]);
            $job->status = 'pending';
            if ($diff) {
                $job->admin_note = $diff;
            }
        }
        $job->save();

        $returnTo = (string) $request->input('return_to', '');
        if ($returnTo !== '') {
            $appHost = parse_url(url('/'), PHP_URL_HOST);
            $retHost = parse_url($returnTo, PHP_URL_HOST);
            $isSafeLocal = (str_starts_with($returnTo, '/') && !str_starts_with($returnTo, '//'))
                || ($retHost && $appHost && strcasecmp($retHost, $appHost) === 0);
            if ($isSafeLocal) {
                return redirect()->to($returnTo)->with('ok', 'تغییرات آگهی با موفقیت ذخیره شد.');
            }
        }

        return redirect()->to(route('dashboard') . '#jobs')->with('ok', 'تغییرات آگهی با موفقیت ذخیره شد.');
    }

    public function toggle(JobPosting $job)
    {
        if ($job->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $job->status = ($job->status === 'active') ? 'closed' : 'active';
        $job->save();

        $msg = ($job->status === 'active') ? 'آگهی مجدداً فعال شد.' : 'آگهی متوقف گردید.';
        return back()->with('ok', $msg);
    }

    public function destroy(JobPosting $job)
    {
        if ($job->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $job->delete();

        return back()->with('ok', 'آگهی استخدام با موفقیت حذف شد.');
    }

    public function applications(JobPosting $job)
    {
        if ($job->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $job->load(['applications.province', 'applications.city', 'company']);

        foreach ($job->applications as $app) {
            \App\Services\ViewTracker::track($app, 'application', $app->user_id);
        }

        return view('dashboard.jobs.applications', compact('job'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
        if ($application->jobPosting->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $status = $request->input('status');
        if (in_array($status, ['new', 'reviewed', 'interview', 'rejected', 'hired'])) {
            $application->status = $status;
        }

        if ($request->has('employer_note')) {
            $application->employer_note = $request->input('employer_note');
        }

        $application->save();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'status' => $application->status]);
        }

        return back()->with('ok', 'وضعیت متقاضی به‌روزرسانی شد.');
    }

    private function cleanNumericInput($val): ?int
    {
        if ($val === null || trim((string)$val) === '') {
            return null;
        }
        $persian = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $arabic  = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        $english = ['0','1','2','3','4','5','6','7','8','9'];
        $val = str_replace($persian, $english, (string)$val);
        $val = str_replace($arabic, $english, $val);
        $val = preg_replace('/[^\d]/', '', $val);
        return $val !== '' ? (int)$val : null;
    }

    private function validateJob(Request $request): array
    {
        $request->merge([
            'salary_min' => $this->cleanNumericInput($request->input('salary_min')),
            'salary_max' => $this->cleanNumericInput($request->input('salary_max')),
        ]);

        return $request->validate([
            'title' => 'required|string|max:191',
            'company_id' => 'nullable|exists:companies,id',
            'category_id' => 'nullable|exists:categories,id',
            'job_type' => 'required|string|max:50',
            'work_shift' => 'nullable|string|max:50',
            'gender' => 'required|string|max:20',
            'military_service' => 'nullable|string|max:50',
            'experience_years' => 'required|string|max:20',
            'salary_type' => 'required|string|max:50',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'province_id' => 'nullable|exists:provinces,id',
            'city_id' => 'nullable|exists:cities,id',
            'workplace_type' => 'required|string|max:50',
            'address' => 'nullable|string|max:500',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'contact_type' => 'required|string|max:50',
            'contact_phone' => 'nullable|string|max:50',
            'contact_whatsapp' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:120',
            'is_immediate' => 'nullable|boolean',
        ]);
    }
}
