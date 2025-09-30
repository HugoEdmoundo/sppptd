<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'nama_lengkap',
        'kelas',
        'no_hp',
        'alamat',
        'status'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function spp()
    {
        return $this->hasMany(Spp::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Scope untuk murid aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}