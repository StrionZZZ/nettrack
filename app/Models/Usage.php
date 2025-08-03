<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usage extends Model
{
    use HasFactory;

    protected $fillable = [
        'computer_id',
        'user_name',
        'start_time',
        'end_time',
        'total_cost',
    ];


    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }
}
