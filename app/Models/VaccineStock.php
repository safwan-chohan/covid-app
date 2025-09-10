<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccineStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id',
        'vaccine_name',
        'available_quantity',
    ];

    public function hospital()
    {
        return $this->belongsTo(User::class, 'hospital_id');
    }
}
