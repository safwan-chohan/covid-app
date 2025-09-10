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
        'address',
        'location',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ✅ Patient appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    // ✅ Hospital appointments
    public function hospitalAppointments()
    {
        return $this->hasMany(Appointment::class, 'hospital_id');
    }

    // ✅ Patient vaccines
    public function vaccines()
    {
        return $this->hasMany(Vaccine::class, 'patient_id');
    }

    

}
