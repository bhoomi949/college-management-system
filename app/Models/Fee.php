<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class Fee extends Model
{
    protected $table = 'fees';

    protected $fillable = [
        'student_id',
        'fee_type',
        'total_amount',
        'paid_amount',
        'payment_date',
        'payment_method',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function transactions()
{
    return $this->hasMany(Transaction::class);
}
}