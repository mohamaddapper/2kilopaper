<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Province;
use App\Models\Resume;
use Illuminate\Console\Command;

class ImportJobSeekersCsv extends Command
{
    protected $signature = 'resumes:import-csv {path? : Path to CSV file} {--only-career : Only fix career_history without overwriting other fields}';
    protected $description = 'Import job seekers from CSV export into resumes table';

    public function handle(): int
    {
        $path = $this->argument('path') ?: storage_path('app/import/job_seekers.csv');
        if (!file_exists($path)) {
            $this->error("CSV file not found: {$path}");
            return 1;
        }

        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->error("Cannot open CSV file: {$path}");
            return 1;
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            $this->error('Empty CSV.');
            fclose($handle);
            return 1;
        }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $provinces = Province::all();
        $cities = City::all();
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($headers)) {
                continue;
            }
            $data = array_combine($headers, $row);

            $firstName = trim($data['field_full_name__first_name'] ?? '');
            $lastName = trim($data['field_full_name__last_name'] ?? '');
            $fullName = trim($firstName . ' ' . $lastName);
            if ($fullName === '') {
                $fullName = trim($data['frontendsubmit_guest__name'] ?? '');
            }
            if ($fullName === '') {
                $fullName = 'کارجو';
            }

            $phone = trim($data['field_phone'] ?? '');
            $jobTitle = trim($data['post_title'] ?? '') ?: 'کارجوی صنعت کاغذ و بسته‌بندی';

            $normalize = fn($s) => trim(preg_replace('/^(استان|شهرستان|شهر|دهستان)\s+/u', '', str_replace(['ي', 'ك', '‌'], ['ی', 'ک', ' '], trim((string)$s))));
            $provName = $normalize($data['location_address__province'] ?? '');
            $cityName = $normalize($data['location_address__city'] ?? '');
            $termId = strtolower(trim($data['location_address__term_id'] ?? ''));

            $termParts = $termId !== '' ? array_filter(explode('-', $termId)) : [];
            $province = $provName ? $provinces->first(fn($p) => str_contains($normalize($p->name), $provName) || str_contains($provName, $normalize($p->name))) : null;
            if (!$province && !empty($termParts)) {
                $province = $provinces->first(fn($p) => $p->slug && (strtolower($p->slug) === $termId || in_array(strtolower($p->slug), $termParts, true)));
            }

            $cityPool = $province ? $cities->where('province_id', $province->id) : $cities;
            $city = $cityName ? $cityPool->first(fn($c) => str_contains($normalize($c->name), $cityName) || str_contains($cityName, $normalize($c->name))) : null;
            if (!$city && !empty($termParts)) {
                $city = $cityPool->first(fn($c) => $c->slug && (strtolower($c->slug) === $termId || in_array(strtolower($c->slug), $termParts, true)));
            }
            if ($city && !$province) {
                $province = $provinces->firstWhere('id', $city->province_id);
            }

            $normPhone = fn($p) => preg_replace('/[^0-9]/', '', strtr(trim((string)$p), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']));
            $phoneDigits = $normPhone($phone);
            $waRaw = trim($data['field_whatsapp'] ?? '');
            $waDigits = $normPhone($waRaw);
            $messengers = ['phone' => [], 'whatsapp' => []];
            if ($waDigits !== '' && $phoneDigits !== '' && $waDigits === $phoneDigits) {
                $waRaw = null;
                $messengers['phone'][] = 'whatsapp';
            } elseif ($waRaw !== '') {
                $messengers['whatsapp'][] = 'whatsapp';
            }

            $workTypeRaw = trim($data['field_cooperation_type_time'] ?? '');
            $workType = match (true) {
                str_contains($workTypeRaw, 'پاره') => 'part_time',
                str_contains($workTypeRaw, 'پروژه') || str_contains($workTypeRaw, 'توافقی') => 'project',
                default => 'full_time',
            };

            $genderRaw = trim($data['field_gender'] ?? '');
            $gender = match ($genderRaw) {
                'آقا' => 'male',
                'خانم' => 'female',
                default => null,
            };

            $birthYear = preg_replace('/[^0-9]/', '', (string)($data['field_year_of_birth'] ?? ''));
            $birthYear = ($birthYear !== '' && (int)$birthYear > 1300) ? (int)$birthYear : null;

            $photoFile = trim($data['directory_photos'] ?? '');
            $photoPath = null;
            if ($photoFile !== '') {
                $base = basename(explode(';', $photoFile)[0]);
                if ($base) {
                    $photoPath = 'uploads/resumes/photos/' . $base;
                }
            }

            $resumeFile = trim($data['field_resume_file'] ?? '');
            $resumePath = null;
            if ($resumeFile !== '') {
                $base = basename(explode(';', $resumeFile)[0]);
                if ($base) {
                    $resumePath = 'uploads/resumes/files/' . $base;
                }
            }

            $careerHistory = [];
            $prevTitle = trim($data['field_field_career_history_fieldset__field_previous_job_title'] ?? '');
            $prevCompany = trim($data['field_field_career_history_fieldset__field_field_name_of_the_company_or_institution'] ?? '');
            if ($prevTitle !== '' || $prevCompany !== '') {
                $splitField = fn($v) => preg_split('/%%|;/', (string)$v);
                $titles = $splitField($prevTitle);
                $companies = $splitField($prevCompany);
                $startYears = $splitField(trim($data['field_field_career_history_fieldset__field_field_year_of_starting_work'] ?? ''));
                $endYears = $splitField(trim($data['field_field_career_history_fieldset__field_field_end_of_work_year'] ?? ''));
                $stillWorking = $splitField(trim($data['field_field_career_history_fieldset__field_field_i_am_still_working_in_this_company'] ?? ''));

                $count = max(count($titles), count($companies));
                for ($i = 0; $i < $count; $i++) {
                    $t = trim($titles[$i] ?? '');
                    $c = trim($companies[$i] ?? '');
                    if ($t === '' && $c === '') continue;
                    $sw = trim($stillWorking[$i] ?? '');
                    $careerHistory[] = [
                        'job_title' => $t,
                        'company' => $c,
                        'start_year' => trim($startYears[$i] ?? ''),
                        'end_year' => trim($endYears[$i] ?? ''),
                        'still_working' => $sw === '1' || strtolower($sw) === 'true' || $sw === 'بله',
                    ];
                }
            }

            if ($this->option('only-career')) {
                if (!empty($careerHistory)) {
                    Resume::where('full_name', $fullName)
                        ->where('phone', $phone ?: 'نامشخص')
                        ->update(['career_history' => $careerHistory]);
                    $imported++;
                }
                continue;
            }

            $bioParts = array_filter([
                trim(strip_tags($data['field_explanation_of_skills'] ?? '')),
                trim(strip_tags($data['post_content'] ?? '')),
            ]);
            $bio = implode("\n\n", $bioParts) ?: null;

            $status = trim($data['post_status'] ?? '') === 'publish' ? 'approved' : 'pending';

            $salaryRaw = trim($data['field_minimum_salary_requested'] ?? '');
            if ($salaryRaw !== '') {
                $salaryEn = strtr($salaryRaw, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
                $salaryDigits = str_replace(['/', ',', '،', ' '], '', $salaryEn);
                if (ctype_digit($salaryDigits) && $salaryDigits !== '') {
                    $salaryRaw = $salaryDigits;
                }
            }

            Resume::updateOrCreate(
                ['full_name' => $fullName, 'phone' => $phone ?: 'نامشخص'],
                [
                    'photo' => $photoPath,
                    'email' => trim($data['frontendsubmit_guest__email'] ?? '') ?: null,
                    'whatsapp' => $waRaw ?: null,
                    'messengers' => $messengers,
                    'gender' => $gender,
                    'birth_year' => $birthYear,
                    'military_status' => trim($data['field_military_service_situation'] ?? '') ?: null,
                    'education_level' => trim($data['field_the_last_level_of_education'] ?? '') ?: null,
                    'field_of_study' => trim($data['field_field_of_study'] ?? '') ?: null,
                    'job_title' => $jobTitle,
                    'province_id' => $province?->id,
                    'city_id' => $city?->id,
                    'address' => trim($data['location_address__address'] ?? '') ?: (trim($data['location_address__street'] ?? '') ?: null),
                    'no_job_record' => !empty(trim($data['field_i_do_not_have_a_job_record'] ?? '')),
                    'career_history' => !empty($careerHistory) ? $careerHistory : null,
                    'work_type' => $workType,
                    'attendance_type' => trim($data['field_conditions_of_attendance'] ?? '') ?: null,
                    'expected_salary' => $salaryRaw ?: null,
                    'bio' => $bio,
                    'resume_file' => $resumePath,
                    'availability' => 'available',
                    'status' => $status,
                ]
            );
            $imported++;
        }

        fclose($handle);
        $this->info("Imported {$imported} job seeker resumes.");
        return 0;
    }
}
