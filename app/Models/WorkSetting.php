<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSetting extends Model
{
    protected $fillable = [
        'office_latitude',
        'office_longitude',
        'max_radius_meters',
        'work_start_time',
        'work_end_time',
        'annual_leave_days',
        'bpjs_tk_percent',
        'bpjs_kes_percent',
        'tax_percent',
        'late_deduction',
        'absent_deduction',
        'overtime_rate_per_hour',
        'default_leave_quota',
    ];
}
