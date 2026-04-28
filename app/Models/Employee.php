<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Employee extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, LogsActivity, InteractsWithMedia;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'base_salary', 'department', 'position', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('employee');
    }

    protected $fillable = [
        'employee_id',
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'department',
        'position',
        'join_date',
        'status',
        'employment_status',
        'contract_end_date',
        'base_salary',
        'bank_name',
        'bank_account',
        'npwp',
        'bpjs_tk',
        'bpjs_kes'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'join_date' => 'date',
        'contract_end_date' => 'date',
        'base_salary' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }



    public function leaves()
    {
        return $this->hasMany(Leave::class, 'employee_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}