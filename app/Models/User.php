<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee()
    {
        // Menghubungkan User ke data Employee berdasarkan ID
        return $this->hasOne(Employee::class, 'user_id', 'id');
    }

    // ============================================
    // ROLE HELPER METHODS
    // ============================================
    
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isHRAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * FIX: Mengizinkan role 'employee' ATAU 'user'
     * Ini langkah darurat agar menu tidak hilang jika di database masih tertulis 'user'
     */
    public function isEmployee(): bool
    {
        return in_array($this->role, ['employee', 'user'], true);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function canManageSystem(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageHR(): bool
    {
        return $this->isAdmin();
    }

    public function canViewOwnData(): bool
    {
        return true;
    }
}