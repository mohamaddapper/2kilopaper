<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class ChangeSummary
{
    public static function build(Model $model, array $labels): ?string
    {
        $dirty = $model->getDirty();
        $parts = [];

        foreach ($dirty as $field => $newVal) {
            if (in_array($field, ['status', 'admin_note', 'updated_at', 'created_at', 'views_count'], true)) {
                continue;
            }
            $label = $labels[$field] ?? $field;
            $oldVal = $model->getOriginal($field);

            $fmt = function ($v) {
                if (is_null($v) || $v === '') return 'خالی';
                if (is_bool($v)) return $v ? 'بله' : 'خیر';
                if (is_array($v)) return count($v) . ' مورد';
                $s = trim(strip_tags((string) $v));
                return mb_strlen($s, 'UTF-8') > 40 ? mb_substr($s, 0, 40, 'UTF-8') . '...' : $s;
            };

            $parts[] = "{$label}: «" . $fmt($oldVal) . "» ← «" . $fmt($newVal) . "»";
        }

        if (empty($parts)) {
            return null;
        }

        return 'تغییرات کاربر: ' . implode(' | ', $parts);
    }
}
