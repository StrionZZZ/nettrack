<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    use HasFactory;

    // Tidak perlu menyertakan 'status' karena sudah dihitung otomatis
    protected $fillable = ['name', 'image_path'];

    // Relasi dengan Usage
    public function usages()
    {
        return $this->hasMany(Usage::class);
    }

    // Aksesori status otomatis
    public function getStatusAttribute()
    {
        $activeUsage = $this->usages()->whereNull('end_time')->exists();
        return $activeUsage ? 'digunakan' : 'tersedia';
    }
}
