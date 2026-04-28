<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description'];

    /**
     * Karyawan yang tergabung di divisi ini (berdasarkan nama divisi)
     */
    public function employees()
    {
        return $this->hasMany(Employee::class, 'department', 'name');
    }
}