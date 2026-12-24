<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendance extends Model
{
    protected $table = 'attendance';
        public $timestamps = false;


    protected $fillable = [
        'student_id',
        'attendance_date',
        'status',
    ];

    public function student(){
        return $this->belongsTo(Student::class);
    }
}
