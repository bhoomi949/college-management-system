<?php

namespace App\Http\Controllers;

use App\Models\attendance;
use App\Models\Student;
use App\Models\Course;
use App\Models\Fee;

class DashboardController extends Controller
{
    public function index()
    {
      //  Total students
         $totalStudents = Student::count();

    //    Total courses
        $totalCourses = Course::count();

      //  Total Attendance
        $totalPresent = Attendance::where('attendance_date', today())
                          ->where('status', 'present')
                          ->count();

     //   pending Fees
        $pendingFees = Fee::get()->sum(function ($fee) {
                 return max(0, $fee->total_amount - $fee->paid_amount);
        });

        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalPresent',
            'pendingFees'
        ));
    }
}
