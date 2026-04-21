<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'email', 'email');
    }

    // ============================================
    // ROLE HELPER METHODS
    // ============================================
    
    /**
     * Super Admin: Akses penuh sistem, konfigurasi, user management
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Admin (HR): Operasional harian - karyawan, payroll, rekrutmen, cuti, absensi
     */
    public function isHRAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * User (Karyawan): Self-service - absen, profil, cuti, slip gaji
     */
    public function isEmployee(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check if user has admin privileges (Super Admin or HR Admin)
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    /**
     * Can manage system configuration (Super Admin only)
     */
    public function canManageSystem(): bool
    {
        return $this->isSuperAdmin();
    }

    /**
     * Can manage HR operations (Admin & Super Admin)
     */
    public function canManageHR(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    /**
     * Can view own data and self-service features (all roles)
     */
    public function canViewOwnData(): bool
    {
        return true;
    }
}
