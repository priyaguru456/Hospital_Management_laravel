<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'date',
        'status',
    ];

    // Relationship: Appointment belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Appointment belongs to Doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
