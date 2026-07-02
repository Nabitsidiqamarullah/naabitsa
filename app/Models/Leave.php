<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Leave extends Model
{
    use SoftDeletes, HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('leave');
    }

    protected $fillable = [
        'employee_id', 
        'type', 
        'start_date', 
        'end_date', 
        'duration', 
        'reason', 
        'status', 
        'approved_by', 
        'rejection_reason',
        'attachment',
        'delegate_to',
        'delegate_task'
    ];

    // PENTING: Supaya format() di View tidak error
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Relasi ke model Employee
     * Pastikan tabel employees memiliki kolom 'id'
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id')->withDefault([
            'name' => 'Karyawan Tidak Terdaftar'
        ]);
    }

    /**
     * Accessor untuk Label Status
     */
    public function getStatusLabelAttribute()
    {
        $status = strtolower($this->status ?? 'pending');
        if (in_array($status, ['pending', 'tertunda'])) return 'Tertunda';
        if (in_array($status, ['disetujui', 'approved'])) return 'Disetujui';
        if (in_array($status, ['ditolak', 'rejected'])) return 'Ditolak';
        return ucfirst($status);
    }

    /**
     * Accessor untuk Warna Badge Status
     */
    public function getStatusBadgeAttribute()
    {
        $status = strtolower($this->status ?? 'pending');
        if (in_array($status, ['pending', 'tertunda'])) return 'bg-yellow-100 text-yellow-800';
        if (in_array($status, ['disetujui', 'approved'])) return 'bg-green-100 text-green-800';
        return 'bg-red-100 text-red-800';
    }

    /**
     * Accessor untuk Label Tipe Cuti
     */
    public function getTypeLabelAttribute()
    {
        $types = [
            'annual' => 'Cuti Tahunan',
            'sick' => 'Sakit',
            'maternity' => 'Melahirkan',
            'paternity' => 'Cuti Ayah',
            'marriage' => 'Menikah',
            'unpaid' => 'Tanpa Bayaran',
            'important_reason' => 'Alasan Penting',
            'other' => 'Lainnya',
        ];

        return $types[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }
}