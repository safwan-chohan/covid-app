<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'patient_id',
        'hospital_id',
        'status',
        'covid_result',
    ];

    /**
     * Relationship: Appointment belongs to a patient (User with role patient)
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Relationship: Appointment belongs to a hospital (User with role hospital)
     */
    public function hospital()
    {
        return $this->belongsTo(User::class, 'hospital_id');
    }
}
