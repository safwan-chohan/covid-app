<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccine extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'dose_number',
        'vaccinated_on',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
