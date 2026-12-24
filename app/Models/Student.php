<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\Fee;
use App\Models\attendance;
use App\Models\Transaction;

class Student extends Model
{
    protected $fillable = [

        'student_code',
        'first_name',
        'last_name',
        'email',
        'photo',
        'phone',
        'date_of_birth',
        'gender',
        'course_id',
        'semester',
        'address',
        'admission_date'

    ];



    public function course()
    {
        return $this->belongsTo(Course::class);
    }



    public function fees()
    {
        return $this->hasMany(Fee::class);
    }



    public function attendance()
    {
        return $this->hasMany(attendance::class);
    }



    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}